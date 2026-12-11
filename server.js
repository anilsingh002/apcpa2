const http = require('http');
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');
const zlib = require('zlib');

const ROOT = __dirname;
const PORT = Number(process.env.PORT || 8000);
const DATA_DIR = path.join(ROOT, 'data');
const SUBMISSIONS_FILE = path.join(DATA_DIR, 'submissions.json');
const UNIT_TAG = 'wpcf7-f1135-p34-o1';
const ALLOWED_SOURCES = ['Referral', 'Google', 'Linkedin', 'Other'];

const MIME_TYPES = {
  '.html': 'text/html; charset=UTF-8',
  '.htm': 'text/html; charset=UTF-8',
  '.css': 'text/css; charset=UTF-8',
  '.js': 'application/javascript; charset=UTF-8',
  '.json': 'application/json; charset=UTF-8',
  '.xml': 'application/xml; charset=UTF-8',
  '.txt': 'text/plain; charset=UTF-8',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.gif': 'image/gif',
  '.svg': 'image/svg+xml',
  '.webp': 'image/webp',
  '.ico': 'image/x-icon',
  '.woff': 'font/woff',
  '.woff2': 'font/woff2',
  '.ttf': 'font/ttf',
  '.eot': 'application/vnd.ms-fontobject',
};

const COMPRESSIBLE_EXTS = new Set(['.html', '.htm', '.css', '.js', '.json', '.xml', '.txt', '.svg']);

const SWV_SCHEMA = {
  version: 'SWV Core 2026-09-20',
  locale: 'en_GB',
  rules: [
    { rule: 'required', field: 'checkbox-313', error: 'Please fill out this field.' },
    { rule: 'required', field: 'text-67', error: 'Please fill out this field.' },
    { rule: 'maxlength', field: 'text-67', error: 'This field has a too long input.', threshold: '400' },
    { rule: 'required', field: 'email-37', error: 'Please fill out this field.' },
    { rule: 'email', field: 'email-37', error: 'Please enter a valid email address.' },
    { rule: 'maxlength', field: 'email-37', error: 'This field has a too long input.', threshold: '400' },
    { rule: 'required', field: 'tel-908', error: 'Please fill out this field.' },
    { rule: 'tel', field: 'tel-908', error: 'Please enter a valid telephone number.' },
    { rule: 'maxlength', field: 'tel-908', error: 'This field has a too long input.', threshold: '400' },
    { rule: 'maxlength', field: 'textarea-902', error: 'This field has a too long input.', threshold: '2000' },
    { rule: 'enum', field: 'checkbox-313', error: 'Undefined value was submitted through this field.', accept: ALLOWED_SOURCES },
  ],
};

function sendJson(res, statusCode, payload) {
  const body = Buffer.from(JSON.stringify(payload), 'utf8');
  res.writeHead(statusCode, {
    'Content-Type': 'application/json; charset=UTF-8',
    'Content-Length': body.length,
    'Cache-Control': 'no-store',
    'X-Content-Type-Options': 'nosniff',
  });
  res.end(body);
}

function parseMultipart(buffer, boundary) {
  const fields = {};
  const raw = buffer.toString('latin1');
  const parts = raw.split('--' + boundary);
  for (const part of parts) {
    const idx = part.indexOf('\r\n\r\n');
    if (idx === -1) continue;
    const headerStr = part.slice(0, idx);
    let valueStr = part.slice(idx + 4);
    if (valueStr.endsWith('\r\n')) {
      valueStr = valueStr.slice(0, -2);
    }
    const nameMatch = headerStr.match(/name="([^"]+)"/);
    if (!nameMatch) continue;
    const name = nameMatch[1];
    const value = Buffer.from(valueStr, 'latin1').toString('utf8');
    if (name.endsWith('[]')) {
      const key = name.slice(0, -2);
      if (!Array.isArray(fields[key])) fields[key] = [];
      fields[key].push(value);
    } else {
      fields[name] = value;
    }
  }
  return fields;
}

function parseFormBody(req, callback) {
  const chunks = [];
  let total = 0;
  req.on('data', (chunk) => {
    total += chunk.length;
    if (total > 1024 * 1024) {
      req.destroy();
      return;
    }
    chunks.push(chunk);
  });
  req.on('end', () => {
    const buf = Buffer.concat(chunks);
    const ct = req.headers['content-type'] || '';
    const boundaryMatch = ct.match(/boundary=(?:"([^"]+)"|([^;\s]+))/i);
    if (boundaryMatch) {
      const boundary = boundaryMatch[1] || boundaryMatch[2];
      callback(parseMultipart(buf, boundary));
      return;
    }
    const params = new URLSearchParams(buf.toString('utf8'));
    const fields = {};
    for (const [k, v] of params.entries()) {
      if (k.endsWith('[]')) {
        const key = k.slice(0, -2);
        if (!Array.isArray(fields[key])) fields[key] = [];
        fields[key].push(v);
      } else {
        fields[k] = v;
      }
    }
    callback(fields);
  });
}

function validateFields(fields) {
  const name = String(fields['text-67'] || '').trim();
  const email = String(fields['email-37'] || '').trim();
  const phone = String(fields['tel-908'] || '').trim();
  const rawSources = fields['checkbox-313'];
  const sources = Array.isArray(rawSources)
    ? rawSources.map((s) => String(s).trim()).filter(Boolean)
    : rawSources
      ? [String(rawSources).trim()]
      : [];
  const services = String(fields['textarea-902'] || '').trim();

  const invalid = [];

  if (!name) {
    invalid.push({ field: 'text-67', message: 'Please fill out this field.', idref: null, error_id: `${UNIT_TAG}-ve-text-67` });
  } else if (name.length > 400) {
    invalid.push({ field: 'text-67', message: 'This field has a too long input.', idref: null, error_id: `${UNIT_TAG}-ve-text-67` });
  }

  if (!email) {
    invalid.push({ field: 'email-37', message: 'Please fill out this field.', idref: null, error_id: `${UNIT_TAG}-ve-email-37` });
  } else if (email.length > 400) {
    invalid.push({ field: 'email-37', message: 'This field has a too long input.', idref: null, error_id: `${UNIT_TAG}-ve-email-37` });
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    invalid.push({ field: 'email-37', message: 'Please enter a valid email address.', idref: null, error_id: `${UNIT_TAG}-ve-email-37` });
  }

  if (!phone) {
    invalid.push({ field: 'tel-908', message: 'Please fill out this field.', idref: null, error_id: `${UNIT_TAG}-ve-tel-908` });
  } else if (phone.length > 400) {
    invalid.push({ field: 'tel-908', message: 'This field has a too long input.', idref: null, error_id: `${UNIT_TAG}-ve-tel-908` });
  } else if (!/^[+]?[0-9\s().-]{7,25}$/.test(phone)) {
    invalid.push({ field: 'tel-908', message: 'Please enter a valid telephone number.', idref: null, error_id: `${UNIT_TAG}-ve-tel-908` });
  }

  if (sources.length === 0) {
    invalid.push({ field: 'checkbox-313', message: 'Please fill out this field.', idref: null, error_id: `${UNIT_TAG}-ve-checkbox-313` });
  } else if (sources.some((s) => !ALLOWED_SOURCES.includes(s))) {
    invalid.push({ field: 'checkbox-313', message: 'Undefined value was submitted through this field.', idref: null, error_id: `${UNIT_TAG}-ve-checkbox-313` });
  }

  if (services.length > 2000) {
    invalid.push({ field: 'textarea-902', message: 'This field has a too long input.', idref: null, error_id: `${UNIT_TAG}-ve-textarea-902` });
  }

  return {
    invalid,
    record: {
      id: crypto.randomBytes(8).toString('hex'),
      submitted_at: new Date().toISOString(),
      name,
      email,
      phone,
      sources,
      services,
    },
  };
}

function saveSubmission(record) {
  fs.mkdirSync(DATA_DIR, { recursive: true });
  let list = [];
  if (fs.existsSync(SUBMISSIONS_FILE)) {
    try {
      const parsed = JSON.parse(fs.readFileSync(SUBMISSIONS_FILE, 'utf8'));
      if (Array.isArray(parsed)) list = parsed;
    } catch (_) {
      list = [];
    }
  }
  list.push(record);
  fs.writeFileSync(SUBMISSIONS_FILE, JSON.stringify(list, null, 2) + '\n', 'utf8');
}

function getCacheHeader(pathname, ext) {
  if (ext === '.html' || ext === '.htm' || ext === '.xml' || ext === '.txt') {
    return 'public, max-age=0, must-revalidate';
  }
  if (pathname.startsWith('/wp-content/') || pathname.startsWith('/wp-includes/') || pathname.startsWith('/assets/')) {
    return 'public, max-age=31536000, immutable';
  }
  return 'public, max-age=86400';
}

const server = http.createServer((req, res) => {
  const reqUrl = new URL(req.url, `http://${req.headers.host || 'localhost'}`);
  let pathname = decodeURIComponent(reqUrl.pathname);

  if (pathname === '/contact-handler.php') {
    const route = reqUrl.searchParams.get('route') || '';
    if (req.method === 'GET' && /^\/?contact-form-7\/v1\/contact-forms\/\d+\/feedback\/schema$/.test(route)) {
      return sendJson(res, 200, SWV_SCHEMA);
    }
    if (req.method === 'GET' && /^\/?contact-form-7\/v1\/contact-forms\/\d+\/refill$/.test(route)) {
      return sendJson(res, 200, { captcha: {}, quiz: {} });
    }
    if (req.method === 'POST' && /^\/?contact-form-7\/v1\/contact-forms\/\d+\/feedback$/.test(route)) {
      return parseFormBody(req, (fields) => {
        const { invalid, record } = validateFields(fields);
        if (invalid.length > 0) {
          return sendJson(res, 200, {
            contact_form_id: 1135,
            status: 'validation_failed',
            message: 'One or more fields have an error. Please check and try again.',
            invalid_fields: invalid,
            posted_data_hash: '',
            into: `#${UNIT_TAG}`,
          });
        }
        saveSubmission(record);
        const hash = crypto.createHash('sha256').update(JSON.stringify(record)).digest('hex').slice(0, 32);
        return sendJson(res, 200, {
          contact_form_id: 1135,
          status: 'mail_sent',
          message: 'Thank you for your message. It has been recorded locally.',
          posted_data_hash: hash,
          into: `#${UNIT_TAG}`,
        });
      });
    }
    return sendJson(res, 404, { code: 'not_found', message: 'Endpoint not found.' });
  }

  if (pathname === '/data' || pathname.startsWith('/data/')) {
    res.writeHead(403, { 'Content-Type': 'text/plain; charset=UTF-8' });
    return res.end('Forbidden');
  }

  if (pathname === '/' || pathname === '/index.php') {
    pathname = '/index.html';
  }

  const safePath = path.normalize(path.join(ROOT, pathname));
  if (!safePath.startsWith(ROOT)) {
    res.writeHead(403);
    return res.end('Forbidden');
  }

  fs.stat(safePath, (err, stats) => {
    if (err || !stats.isFile()) {
      res.writeHead(404, { 'Content-Type': 'text/plain; charset=UTF-8' });
      return res.end('Not Found');
    }

    const ext = path.extname(safePath).toLowerCase();
    const etag = `"${stats.size.toString(16)}-${Math.floor(stats.mtimeMs).toString(16)}"`;
    if (req.headers['if-none-match'] === etag) {
      res.writeHead(304, {
        ETag: etag,
        'Cache-Control': getCacheHeader(pathname, ext),
      });
      return res.end();
    }

    const headers = {
      'Content-Type': MIME_TYPES[ext] || 'application/octet-stream',
      'Cache-Control': getCacheHeader(pathname, ext),
      ETag: etag,
      'X-Content-Type-Options': 'nosniff',
      'Referrer-Policy': 'strict-origin-when-cross-origin',
    };

    const acceptEncoding = String(req.headers['accept-encoding'] || '');
    const stream = fs.createReadStream(safePath);

    if (COMPRESSIBLE_EXTS.has(ext) && stats.size >= 512) {
      if (acceptEncoding.includes('br')) {
        headers['Content-Encoding'] = 'br';
        headers['Vary'] = 'Accept-Encoding';
        res.writeHead(200, headers);
        return stream.pipe(zlib.createBrotliCompress()).pipe(res);
      }
      if (acceptEncoding.includes('gzip')) {
        headers['Content-Encoding'] = 'gzip';
        headers['Vary'] = 'Accept-Encoding';
        res.writeHead(200, headers);
        return stream.pipe(zlib.createGzip()).pipe(res);
      }
    }

    headers['Content-Length'] = stats.size;
    res.writeHead(200, headers);
    stream.pipe(res);
  });
});

server.listen(PORT, '127.0.0.1', () => {
  console.log(`Server running at http://127.0.0.1:${PORT}/`);
});
