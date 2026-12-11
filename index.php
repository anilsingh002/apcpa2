<?php
declare(strict_types=1);
$formStatus = (string)($_GET['form_status'] ?? '');
$formNotice = match ($formStatus) {
    'sent' => 'Thank you for your message. It has been recorded locally.',
    'invalid' => 'One or more fields have an error. Please check and try again.',
    'failed' => 'There was an error saving your message locally. Please try again later.',
    default => '',
};
$cf7ClassStatus = match ($formStatus) {
    'sent' => 'sent',
    'invalid' => 'invalid',
    'failed' => 'failed',
    default => 'init',
};
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Abhishek Patel, CPA, PLLC &#8211; Certified Public Accountant | Houston &amp; Tomball, TX</title>
<meta name="description" content="Abhishek Patel, CPA, PLLC is a licensed Texas CPA firm serving Tomball and Houston, TX with tax preparation &amp; planning, IRS representation, bookkeeping, payroll, financial statements, and accounting software implementation." />
<meta name="keywords" content="Abhishek Patel CPA, CPA Tomball TX, CPA Houston TX, Tax Preparation Houston, IRS Representation, Bookkeeping Services, Business Formation CPA, Accounting Software Implementation" />
<meta name="author" content="Abhishek Patel, CPA, PLLC" />
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
<meta name="theme-color" content="#38383B" />
<link rel="canonical" href="./" />
<meta property="og:type" content="website" />
<meta property="og:locale" content="en_US" />
<meta property="og:site_name" content="Abhishek Patel, CPA, PLLC" />
<meta property="og:title" content="Abhishek Patel, CPA, PLLC | CPA Firm in Tomball &amp; Houston, TX" />
<meta property="og:description" content="Serving with Integrity &amp; Excellence. Tax Preparation &amp; Planning, IRS Representation, Accounting &amp; Bookkeeping, Payroll, and Business Consultation in Houston &amp; Tomball, TX." />
<meta property="og:url" content="https://apcpa.us/" />
<meta property="og:image" content="wp-content/uploads/2023/09/pexels-matthew-twin-9313987-1.jpg" />
<meta property="og:image:alt" content="Abhishek Patel, CPA, PLLC — Houston &amp; Tomball, Texas" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Abhishek Patel, CPA, PLLC | CPA Firm in Tomball &amp; Houston, TX" />
<meta name="twitter:description" content="Licensed Texas CPA firm providing tax preparation, IRS representation, bookkeeping, payroll, and financial advisory in Houston &amp; Tomball, TX." />
<meta name="twitter:image" content="wp-content/uploads/2023/09/pexels-matthew-twin-9313987-1.jpg" />
<link rel="preconnect" href="https://assets.calendly.com" crossorigin />
<link rel="dns-prefetch" href="https://maps.google.com" />
<link rel="preload" as="image" href="wp-content/uploads/2023/09/pexels-matthew-twin-9313987-1.jpg" fetchpriority="high" />
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "AccountingService",
  "name": "Abhishek Patel, CPA, PLLC",
  "description": "Certified Public Accountant licensed in Texas offering tax preparation & planning, IRS representation, accounting & bookkeeping, business formations, payroll, financial statements, and accounting software implementation.",
  "url": "https://apcpa.us/",
  "telephone": "+1-860-984-2150",
  "email": "apatel@apcpa.us",
  "image": "wp-content/uploads/2023/09/Abhishek-image.png",
  "logo": "wp-content/uploads/elementor/thumbs/Abhishek-Pate-qey0d5hnbkg0rjubmk1jy12531q6iug8rg4sb5uu3s.png",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "13314 Columbia Key Dr",
    "addressLocality": "Tomball",
    "addressRegion": "TX",
    "postalCode": "77377",
    "addressCountry": "US"
  },
  "areaServed": ["Tomball, TX", "Houston, TX", "Texas"],
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
      "opens": "09:00",
      "closes": "17:00"
    },
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Saturday", "Sunday"],
      "opens": "10:00",
      "closes": "18:00"
    }
  ],
  "sameAs": [
    "https://www.linkedin.com/in/abhishek-patel-cpa-msat-81194823"
  ]
}
</script>
<link rel="alternate" type="application/rss+xml" title="Abhishek Patel, CPA, PLLC &raquo; Feed" href="https://apcpa.us/index.php/feed/" />
<link rel="alternate" type="application/rss+xml" title="Abhishek Patel, CPA, PLLC &raquo; Comments Feed" href="https://apcpa.us/index.php/comments/feed/" />
<style id="wp-img-auto-sizes-contain-inline-css">
img:is([sizes=auto i],[sizes^="auto," i]){contain-intrinsic-size:3000px 1500px}
/*# sourceURL=wp-img-auto-sizes-contain-inline-css */
</style>
 
<link rel='stylesheet' id='hfe-widgets-style-css' href='wp-content/plugins/header-footer-elementor/inc/widgets-css/frontend.css?ver=2.9.8' media='all' />
<style id="global-styles-inline-css">
:root{--wp--preset--aspect-ratio--square: 1;--wp--preset--aspect-ratio--4-3: 4/3;--wp--preset--aspect-ratio--3-4: 3/4;--wp--preset--aspect-ratio--3-2: 3/2;--wp--preset--aspect-ratio--2-3: 2/3;--wp--preset--aspect-ratio--16-9: 16/9;--wp--preset--aspect-ratio--9-16: 9/16;--wp--preset--color--black: #000000;--wp--preset--color--cyan-bluish-gray: #abb8c3;--wp--preset--color--white: #ffffff;--wp--preset--color--pale-pink: #f78da7;--wp--preset--color--vivid-red: #cf2e2e;--wp--preset--color--luminous-vivid-orange: #ff6900;--wp--preset--color--luminous-vivid-amber: #fcb900;--wp--preset--color--light-green-cyan: #7bdcb5;--wp--preset--color--vivid-green-cyan: #00d084;--wp--preset--color--pale-cyan-blue: #8ed1fc;--wp--preset--color--vivid-cyan-blue: #0693e3;--wp--preset--color--vivid-purple: #9b51e0;--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg,rgb(6,147,227) 0%,rgb(155,81,224) 100%);--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg,rgb(122,220,180) 0%,rgb(0,208,130) 100%);--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg,rgb(252,185,0) 0%,rgb(255,105,0) 100%);--wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg,rgb(255,105,0) 0%,rgb(207,46,46) 100%);--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg,rgb(238,238,238) 0%,rgb(169,184,195) 100%);--wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg,rgb(74,234,220) 0%,rgb(151,120,209) 20%,rgb(207,42,186) 40%,rgb(238,44,130) 60%,rgb(251,105,98) 80%,rgb(254,248,76) 100%);--wp--preset--gradient--blush-light-purple: linear-gradient(135deg,rgb(255,206,236) 0%,rgb(152,150,240) 100%);--wp--preset--gradient--blush-bordeaux: linear-gradient(135deg,rgb(254,205,165) 0%,rgb(254,45,45) 50%,rgb(107,0,62) 100%);--wp--preset--gradient--luminous-dusk: linear-gradient(135deg,rgb(255,203,112) 0%,rgb(199,81,192) 50%,rgb(65,88,208) 100%);--wp--preset--gradient--pale-ocean: linear-gradient(135deg,rgb(255,245,203) 0%,rgb(182,227,212) 50%,rgb(51,167,181) 100%);--wp--preset--gradient--electric-grass: linear-gradient(135deg,rgb(202,248,128) 0%,rgb(113,206,126) 100%);--wp--preset--gradient--midnight: linear-gradient(135deg,rgb(2,3,129) 0%,rgb(40,116,252) 100%);--wp--preset--font-size--small: 13px;--wp--preset--font-size--medium: 20px;--wp--preset--font-size--large: 36px;--wp--preset--font-size--x-large: 42px;--wp--preset--text-shadow--light: 0.05em 0.05em 0.1em rgba(0, 0, 0, 0.3);--wp--preset--text-shadow--strong: 0.1em 0.1em 0.25em rgba(0, 0, 0, 0.5);--wp--preset--spacing--20: 0.44rem;--wp--preset--spacing--30: 0.67rem;--wp--preset--spacing--40: 1rem;--wp--preset--spacing--50: 1.5rem;--wp--preset--spacing--60: 2.25rem;--wp--preset--spacing--70: 3.38rem;--wp--preset--spacing--80: 5.06rem;--wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);--wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);--wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);--wp--preset--shadow--outlined: 6px 6px 0px -3px rgb(255, 255, 255), 6px 6px rgb(0, 0, 0);--wp--preset--shadow--crisp: 6px 6px 0px rgb(0, 0, 0);}.wp-block-button{--wp--preset--dimension--25: 25%;--wp--preset--dimension--50: 50%;--wp--preset--dimension--75: 75%;--wp--preset--dimension--100: 100%;}:root { --wp--style--global--content-size: 800px;--wp--style--global--wide-size: 1200px; }:where(body) { margin: 0; }.wp-site-blocks > .alignleft { float: left; margin-right: 2em; }.wp-site-blocks > .alignright { float: right; margin-left: 2em; }.wp-site-blocks > .aligncenter { justify-content: center; margin-left: auto; margin-right: auto; }:where(.wp-site-blocks) > * { margin-block-start: 24px; margin-block-end: 0; }:where(.wp-site-blocks) > :first-child { margin-block-start: 0; }:where(.wp-site-blocks) > :last-child { margin-block-end: 0; }:root { --wp--style--block-gap: 24px; }:root :where(.is-layout-flow) > :first-child{margin-block-start: 0;}:root :where(.is-layout-flow) > :last-child{margin-block-end: 0;}:root :where(.is-layout-flow) > *{margin-block-start: 24px;margin-block-end: 0;}:root :where(.is-layout-constrained) > :first-child{margin-block-start: 0;}:root :where(.is-layout-constrained) > :last-child{margin-block-end: 0;}:root :where(.is-layout-constrained) > *{margin-block-start: 24px;margin-block-end: 0;}:root :where(.is-layout-flex){gap: 24px;}:root :where(.is-layout-grid){gap: 24px;}.is-layout-flow > .alignleft{float: left;margin-left: 0;margin-right: 2em;}.is-layout-flow > .alignright{float: right;margin-left: 2em;margin-right: 0;}.is-layout-flow > .aligncenter{margin-left: auto !important;margin-right: auto !important;}.is-layout-constrained > .alignleft{float: left;margin-left: 0;margin-right: 2em;}.is-layout-constrained > .alignright{float: right;margin-left: 2em;margin-right: 0;}.is-layout-constrained > .aligncenter{margin-left: auto !important;margin-right: auto !important;}.is-layout-constrained > :where(:not(.alignleft):not(.alignright):not(.alignfull)){max-width: var(--wp--style--global--content-size);margin-left: auto !important;margin-right: auto !important;}.is-layout-constrained > .alignwide{max-width: var(--wp--style--global--wide-size);}body .is-layout-flex{display: flex;}.is-layout-flex{flex-wrap: wrap;align-items: center;}.is-layout-flex > :is(*, div){margin: 0;}body .is-layout-grid{display: grid;}.is-layout-grid > :is(*, div){margin: 0;}body{padding-top: 0px;padding-right: 0px;padding-bottom: 0px;padding-left: 0px;}:root :where(.wp-element-button, .wp-block-button__link){background-color: #32373c;border-width: 0;color: #fff;font-family: inherit;font-size: inherit;font-style: inherit;font-weight: inherit;letter-spacing: inherit;line-height: inherit;padding-top: calc(0.667em + 2px);padding-right: calc(1.333em + 2px);padding-bottom: calc(0.667em + 2px);padding-left: calc(1.333em + 2px);text-decoration: none;text-transform: inherit;}.has-black-color{color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-color{color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-color{color: var(--wp--preset--color--white) !important;}.has-pale-pink-color{color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-color{color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-color{color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-color{color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-color{color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-color{color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-color{color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-color{color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-color{color: var(--wp--preset--color--vivid-purple) !important;}.has-black-background-color{background-color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-background-color{background-color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-background-color{background-color: var(--wp--preset--color--white) !important;}.has-pale-pink-background-color{background-color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-background-color{background-color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-background-color{background-color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-background-color{background-color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-background-color{background-color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-background-color{background-color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-background-color{background-color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-background-color{background-color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-background-color{background-color: var(--wp--preset--color--vivid-purple) !important;}.has-black-border-color{border-color: var(--wp--preset--color--black) !important;}.has-cyan-bluish-gray-border-color{border-color: var(--wp--preset--color--cyan-bluish-gray) !important;}.has-white-border-color{border-color: var(--wp--preset--color--white) !important;}.has-pale-pink-border-color{border-color: var(--wp--preset--color--pale-pink) !important;}.has-vivid-red-border-color{border-color: var(--wp--preset--color--vivid-red) !important;}.has-luminous-vivid-orange-border-color{border-color: var(--wp--preset--color--luminous-vivid-orange) !important;}.has-luminous-vivid-amber-border-color{border-color: var(--wp--preset--color--luminous-vivid-amber) !important;}.has-light-green-cyan-border-color{border-color: var(--wp--preset--color--light-green-cyan) !important;}.has-vivid-green-cyan-border-color{border-color: var(--wp--preset--color--vivid-green-cyan) !important;}.has-pale-cyan-blue-border-color{border-color: var(--wp--preset--color--pale-cyan-blue) !important;}.has-vivid-cyan-blue-border-color{border-color: var(--wp--preset--color--vivid-cyan-blue) !important;}.has-vivid-purple-border-color{border-color: var(--wp--preset--color--vivid-purple) !important;}.has-vivid-cyan-blue-to-vivid-purple-gradient-background{background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;}.has-light-green-cyan-to-vivid-green-cyan-gradient-background{background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;}.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background{background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;}.has-luminous-vivid-orange-to-vivid-red-gradient-background{background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;}.has-very-light-gray-to-cyan-bluish-gray-gradient-background{background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;}.has-cool-to-warm-spectrum-gradient-background{background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;}.has-blush-light-purple-gradient-background{background: var(--wp--preset--gradient--blush-light-purple) !important;}.has-blush-bordeaux-gradient-background{background: var(--wp--preset--gradient--blush-bordeaux) !important;}.has-luminous-dusk-gradient-background{background: var(--wp--preset--gradient--luminous-dusk) !important;}.has-pale-ocean-gradient-background{background: var(--wp--preset--gradient--pale-ocean) !important;}.has-electric-grass-gradient-background{background: var(--wp--preset--gradient--electric-grass) !important;}.has-midnight-gradient-background{background: var(--wp--preset--gradient--midnight) !important;}.has-small-font-size{font-size: var(--wp--preset--font-size--small) !important;}.has-medium-font-size{font-size: var(--wp--preset--font-size--medium) !important;}.has-large-font-size{font-size: var(--wp--preset--font-size--large) !important;}.has-x-large-font-size{font-size: var(--wp--preset--font-size--x-large) !important;}.has-light-text-shadow{text-shadow: var(--wp--preset--text-shadow--light) !important;}.has-strong-text-shadow{text-shadow: var(--wp--preset--text-shadow--strong) !important;}
:root :where(.wp-block-icon svg){width: 24px;}
:root :where(.wp-block-pullquote){font-size: 1.5em;line-height: 1.6;}
/*# sourceURL=global-styles-inline-css */
</style>
<link rel='stylesheet' id='contact-form-7-css' href='wp-content/plugins/contact-form-7/includes/css/styles.css?ver=6.2.6' media='all' />
<link rel='stylesheet' id='hfe-style-css' href='wp-content/plugins/header-footer-elementor/assets/css/header-footer-elementor.css?ver=2.9.8' media='all' />
<link rel='stylesheet' id='elementor-icons-css' href='wp-content/plugins/elementor/assets/lib/eicons/css/elementor-icons.min.css?ver=5.57.0' media='all' />
<link rel='stylesheet' id='elementor-frontend-css' href='wp-content/plugins/elementor/assets/css/frontend.min.css?ver=4.4.3' media='all' />
<link rel='stylesheet' id='elementor-post-7-css' href='wp-content/uploads/elementor/css/post-7.css?ver=1796790463' media='all' />
<link rel='stylesheet' id='widget-heading-css' href='wp-content/plugins/elementor/assets/css/widget-heading.min.css?ver=4.4.3' media='all' />
<link rel='stylesheet' id='swiper-css' href='wp-content/plugins/qi-addons-for-elementor/assets/plugins/swiper/8.4.5/swiper.min.css?ver=8.4.5' media='all' />
<link rel='stylesheet' id='e-swiper-css' href='wp-content/plugins/elementor/assets/css/conditionals/e-swiper.min.css?ver=4.4.3' media='all' />
<link rel='stylesheet' id='widget-icon-list-css' href='wp-content/plugins/elementor/assets/css/widget-icon-list.min.css?ver=4.4.3' media='all' />
<link rel='stylesheet' id='widget-spacer-css' href='wp-content/plugins/elementor/assets/css/widget-spacer.min.css?ver=4.4.3' media='all' />
<link rel='stylesheet' id='e-animation-grow-css' href='wp-content/plugins/elementor/assets/lib/animations/styles/e-animation-grow.min.css?ver=4.4.3' media='all' />
<link rel='stylesheet' id='elementor-post-34-css' href='wp-content/uploads/elementor/css/post-34.css?ver=1796790463' media='all' />
<link rel='stylesheet' id='elementor-post-630-css' href='wp-content/uploads/elementor/css/post-630.css?ver=1796790463' media='all' />
<link rel='stylesheet' id='elementor-post-440-css' href='wp-content/uploads/elementor/css/post-440.css?ver=1796790463' media='all' />
<link rel='stylesheet' id='qi-addons-for-elementor-grid-style-css' href='wp-content/plugins/qi-addons-for-elementor/assets/css/grid.min.css?ver=1.11.5' media='all' />
<link rel='stylesheet' id='qi-addons-for-elementor-helper-parts-style-css' href='wp-content/plugins/qi-addons-for-elementor/assets/css/helper-parts.min.css?ver=1.11.5' media='all' />
<link rel='stylesheet' id='qi-addons-for-elementor-style-css' href='wp-content/plugins/qi-addons-for-elementor/assets/css/main.min.css?ver=1.11.5' media='all' />
<link rel='stylesheet' id='font-awesome-css' href='wp-content/plugins/elementor/assets/lib/font-awesome/css/font-awesome.min.css?ver=4.7.0' media='all' />
<link rel='stylesheet' id='hello-elementor-css' href='wp-content/themes/hello-elementor/assets/css/reset.css?ver=3.5.2' media='all' />
<link rel='stylesheet' id='hello-elementor-theme-style-css' href='wp-content/themes/hello-elementor/assets/css/theme.css?ver=3.5.2' media='all' />
<link rel='stylesheet' id='hello-elementor-header-footer-css' href='wp-content/themes/hello-elementor/assets/css/header-footer.css?ver=3.5.2' media='all' />
<link rel='stylesheet' id='local-google-fonts-css' href='assets/css/google-fonts.css' media='all' />



<link rel='stylesheet' id='elementor-icons-shared-0-css' href='wp-content/plugins/elementor/assets/lib/font-awesome/css/fontawesome.min.css?ver=5.15.3' media='all' />
<link rel='stylesheet' id='elementor-icons-fa-solid-css' href='wp-content/plugins/elementor/assets/lib/font-awesome/css/solid.min.css?ver=5.15.3' media='all' />
<link rel='stylesheet' id='elementor-icons-fa-regular-css' href='wp-content/plugins/elementor/assets/lib/font-awesome/css/regular.min.css?ver=5.15.3' media='all' />
<link rel='stylesheet' id='elementor-icons-fa-brands-css' href='wp-content/plugins/elementor/assets/lib/font-awesome/css/brands.min.css?ver=5.15.3' media='all' />

<meta name="generator" content="WordPress 7.2" />
<!-- HFCM by 99 Robots - Snippet # 1: Schedule Free Consultation -->
<!-- Calendly badge widget begin -->
<link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
<script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
<script type="text/javascript">window.onload = function() { Calendly.initBadgeWidget({ url: 'https://calendly.com/apcpaus/free-consultation', text: 'Schedule Free Consultation', color: '#CA5230', textColor: '#ffffff', branding: true }); }</script>
<!-- Calendly badge widget end -->
<!-- /end HFCM by 99 Robots -->
<meta name="generator" content="Elementor 4.4.3; features: additional_custom_breakpoints; settings: css_print_method-external, google_font-enabled, font_display-swap">
			<style>
				.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload),
				.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload) * {
					background-image: none !important;
				}
				@media screen and (max-height: 1024px) {
					.e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload),
					.e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload) * {
						background-image: none !important;
					}
				}
				@media screen and (max-height: 640px) {
					.e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload),
					.e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload) * {
						background-image: none !important;
					}
				}
			</style>
			<link rel="icon" href="wp-content/uploads/2023/08/Ap_CPA__7_-removebg-preview-1-150x150.png" sizes="32x32" />
<link rel="icon" href="wp-content/uploads/2023/08/Ap_CPA__7_-removebg-preview-1-300x300.png" sizes="192x192" />
<link rel="apple-touch-icon" href="wp-content/uploads/2023/08/Ap_CPA__7_-removebg-preview-1-300x300.png" />
<meta name="msapplication-TileImage" content="wp-content/uploads/2023/08/Ap_CPA__7_-removebg-preview-1-300x300.png" />
<style id="wp-custom-css">
div.wpcf7 {
  max-width: 500px; /* set the max-width you prefer */
  margin: 0 auto;
	}
div.wpcf7 input:not([type="checkbox"]),
div.wpcf7 textarea {
  width: 100%;
}
div.wpcf7 label {
  display: block;
	
}
</style>
<style id="hero-banner-fallback-css">
.elementor-34 .elementor-element.elementor-element-1ac2810a > .elementor-element-populated {
  background-image: url("wp-content/uploads/2023/09/pexels-matthew-twin-9313987-1.jpg");
  background-position: center center;
  background-size: cover;
  background-repeat: no-repeat;
}
</style>
<link rel='stylesheet' id='apcpa-mobile-seo-fixes-css' href='assets/css/mobile-seo-fixes.css' media='all' />
</head>

<body class="home wp-singular page-template page-template-elementor_header_footer page page-id-34 wp-embed-responsive wp-theme-hello-elementor ehf-header ehf-footer ehf-template-hello-elementor ehf-stylesheet-hello-elementor qodef-qi--no-touch qi-addons-for-elementor-1.11.5 hello-elementor-default elementor-default elementor-template-full-width elementor-kit-7 elementor-page elementor-page-34">
	<style id="hfe-skip-link-style">
		.hfe-skip-link{position:absolute;width:1px;height:1px;margin:-1px;padding:0;border:0;overflow:hidden;clip:rect(0,0,0,0);clip-path:inset(50%);white-space:nowrap;}
		.hfe-skip-link:focus{position:fixed;top:0;inset-inline-start:0;width:auto;height:auto;margin:0;padding:0.75em 1.5em;overflow:visible;clip:auto;clip-path:none;white-space:normal;z-index:100000;background:#fff;color:#0073aa;font-size:14px;text-decoration:underline;border-radius:0 0 3px 0;outline:2px solid #0073aa;outline-offset:-2px;}
	</style>
	<a class="hfe-skip-link" href="#content">Skip to main content</a><div id="page" class="hfeed site">

		<header id="masthead" itemscope="itemscope" itemtype="https://schema.org/WPHeader">
			<p class="main-title bhf-hidden" itemprop="headline"><a href="./" title="Abhishek Patel, CPA, PLLC" rel="home">Abhishek Patel, CPA, PLLC</a></p>
			<style>.elementor-630 .elementor-element.elementor-element-9528fc7 > .elementor-container > .elementor-column > .elementor-widget-wrap{align-content:center;align-items:center;}.elementor-630 .elementor-element.elementor-element-9528fc7:not(.elementor-motion-effects-element-type-background), .elementor-630 .elementor-element.elementor-element-9528fc7 > .elementor-motion-effects-container > .elementor-motion-effects-layer{background-color:#F6F4EF;}.elementor-630 .elementor-element.elementor-element-9528fc7{transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;}.elementor-630 .elementor-element.elementor-element-9528fc7 > .elementor-background-overlay{transition:background 0.3s, border-radius 0.3s, opacity 0.3s;}.elementor-widget-site-logo .hfe-site-logo-container .hfe-site-logo-img{border-color:var( --e-global-color-primary );}.elementor-widget-site-logo .widget-image-caption{color:var( --e-global-color-text );font-family:var( --e-global-typography-text-font-family ), Sans-serif;font-size:var( --e-global-typography-text-font-size );font-weight:var( --e-global-typography-text-font-weight );text-transform:var( --e-global-typography-text-text-transform );font-style:var( --e-global-typography-text-font-style );text-decoration:var( --e-global-typography-text-text-decoration );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );}.elementor-630 .elementor-element.elementor-element-1280782 .hfe-site-logo-container, .elementor-630 .elementor-element.elementor-element-1280782 .hfe-caption-width figcaption{text-align:center;}.elementor-630 .elementor-element.elementor-element-1280782 .widget-image-caption{margin-top:0px;margin-bottom:0px;}.elementor-630 .elementor-element.elementor-element-1280782{width:var( --container-widget-width, 73.33% );max-width:73.33%;--container-widget-width:73.33%;--container-widget-flex-grow:0;}.elementor-630 .elementor-element.elementor-element-1280782 .hfe-site-logo-container .hfe-site-logo-img{border-style:none;}.elementor-widget-text-editor{font-family:var( --e-global-typography-text-font-family ), Sans-serif;font-size:var( --e-global-typography-text-font-size );font-weight:var( --e-global-typography-text-font-weight );text-transform:var( --e-global-typography-text-text-transform );font-style:var( --e-global-typography-text-font-style );text-decoration:var( --e-global-typography-text-text-decoration );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );color:var( --e-global-color-text );}.elementor-widget-text-editor.elementor-drop-cap-view-stacked .elementor-drop-cap{background-color:var( --e-global-color-primary );}.elementor-widget-text-editor.elementor-drop-cap-view-framed .elementor-drop-cap, .elementor-widget-text-editor.elementor-drop-cap-view-default .elementor-drop-cap{color:var( --e-global-color-primary );border-color:var( --e-global-color-primary );}.elementor-630 .elementor-element.elementor-element-90ba1a4{text-align:center;font-family:"Montserrat", Sans-serif;font-size:16px;font-weight:600;text-transform:none;font-style:normal;text-decoration:none;line-height:1em;letter-spacing:2.1px;word-spacing:1px;text-shadow:0px 0px 10px rgba(0,0,0,0.3);color:#47484A;}.elementor-widget-button .elementor-button{background-color:var( --e-global-color-accent );font-family:var( --e-global-typography-accent-font-family ), Sans-serif;font-size:var( --e-global-typography-accent-font-size );font-weight:var( --e-global-typography-accent-font-weight );text-transform:var( --e-global-typography-accent-text-transform );font-style:var( --e-global-typography-accent-font-style );text-decoration:var( --e-global-typography-accent-text-decoration );line-height:var( --e-global-typography-accent-line-height );letter-spacing:var( --e-global-typography-accent-letter-spacing );}.elementor-630 .elementor-element.elementor-element-4191f7d .elementor-button{background-color:#38383B;}.elementor-630 .elementor-element.elementor-element-4191f7d .elementor-button:hover, .elementor-630 .elementor-element.elementor-element-4191f7d .elementor-button:focus{background-color:#818186;}.elementor-630 .elementor-element.elementor-element-4191f7d{width:var( --container-widget-width, 88.189% );max-width:88.189%;--container-widget-width:88.189%;--container-widget-flex-grow:0;}@media(max-width:1024px) and (min-width:768px){.elementor-630 .elementor-element.elementor-element-1113f69{width:13%;}.elementor-630 .elementor-element.elementor-element-22ff099{width:65%;}.elementor-630 .elementor-element.elementor-element-9322b4f{width:21%;}}@media(max-width:1024px){.elementor-630 .elementor-element.elementor-element-9528fc7 > .elementor-container{max-width:734px;}.elementor-widget-site-logo .widget-image-caption{font-size:var( --e-global-typography-text-font-size );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );}.elementor-630 .elementor-element.elementor-element-1280782 .hfe-site-logo-container, .elementor-630 .elementor-element.elementor-element-1280782 .hfe-caption-width figcaption{text-align:left;}.elementor-630 .elementor-element.elementor-element-1280782{width:var( --container-widget-width, 89.988px );max-width:89.988px;--container-widget-width:89.988px;--container-widget-flex-grow:0;}.elementor-widget-text-editor{font-size:var( --e-global-typography-text-font-size );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );}.elementor-630 .elementor-element.elementor-element-90ba1a4{width:var( --container-widget-width, 477.1px );max-width:477.1px;--container-widget-width:477.1px;--container-widget-flex-grow:0;column-gap:0px;font-size:14px;}.elementor-widget-button .elementor-button{font-size:var( --e-global-typography-accent-font-size );line-height:var( --e-global-typography-accent-line-height );letter-spacing:var( --e-global-typography-accent-letter-spacing );}.elementor-630 .elementor-element.elementor-element-4191f7d{width:var( --container-widget-width, 140.575px );max-width:140.575px;--container-widget-width:140.575px;--container-widget-flex-grow:0;align-self:center;}}@media(max-width:767px){.elementor-630 .elementor-element.elementor-element-9528fc7 > .elementor-container{max-width:500px;text-align:start;}.elementor-630 .elementor-element.elementor-element-1113f69{width:20%;}.elementor-630 .elementor-element.elementor-element-1113f69 > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){margin-block-end:20px;}.elementor-630 .elementor-element.elementor-element-1113f69 > .elementor-element-populated{text-align:start;}.elementor-widget-site-logo .widget-image-caption{font-size:var( --e-global-typography-text-font-size );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );}.elementor-630 .elementor-element.elementor-element-1280782{width:var( --container-widget-width, 58px );max-width:58px;--container-widget-width:58px;--container-widget-flex-grow:0;}.elementor-630 .elementor-element.elementor-element-22ff099{width:46%;}.elementor-widget-text-editor{font-size:var( --e-global-typography-text-font-size );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );}.elementor-630 .elementor-element.elementor-element-90ba1a4{width:var( --container-widget-width, 207px );max-width:207px;--container-widget-width:207px;--container-widget-flex-grow:0;}.elementor-630 .elementor-element.elementor-element-9322b4f{width:32%;}.elementor-widget-button .elementor-button{font-size:var( --e-global-typography-accent-font-size );line-height:var( --e-global-typography-accent-line-height );letter-spacing:var( --e-global-typography-accent-letter-spacing );}.elementor-630 .elementor-element.elementor-element-4191f7d{width:var( --container-widget-width, 88.438px );max-width:88.438px;--container-widget-width:88.438px;--container-widget-flex-grow:0;}}</style>		<div data-elementor-type="wp-post" data-elementor-id="630" class="elementor elementor-630">
						<section class="elementor-section elementor-top-section elementor-element elementor-element-9528fc7 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="9528fc7" data-element_type="section" data-e-type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-16 elementor-top-column elementor-element elementor-element-1113f69" data-id="1113f69" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-1280782 elementor-widget__width-initial elementor-widget-tablet__width-initial elementor-widget-mobile__width-initial elementor-widget elementor-widget-site-logo" data-id="1280782" data-element_type="widget" data-e-type="widget" data-settings="{&quot;align_tablet&quot;:&quot;left&quot;,&quot;align&quot;:&quot;center&quot;,&quot;width&quot;:{&quot;unit&quot;:&quot;%&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;width_tablet&quot;:{&quot;unit&quot;:&quot;%&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;width_mobile&quot;:{&quot;unit&quot;:&quot;%&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;space&quot;:{&quot;unit&quot;:&quot;%&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;space_tablet&quot;:{&quot;unit&quot;:&quot;%&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;space_mobile&quot;:{&quot;unit&quot;:&quot;%&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;image_border_radius&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;top&quot;:&quot;&quot;,&quot;right&quot;:&quot;&quot;,&quot;bottom&quot;:&quot;&quot;,&quot;left&quot;:&quot;&quot;,&quot;isLinked&quot;:true},&quot;image_border_radius_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;top&quot;:&quot;&quot;,&quot;right&quot;:&quot;&quot;,&quot;bottom&quot;:&quot;&quot;,&quot;left&quot;:&quot;&quot;,&quot;isLinked&quot;:true},&quot;image_border_radius_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;top&quot;:&quot;&quot;,&quot;right&quot;:&quot;&quot;,&quot;bottom&quot;:&quot;&quot;,&quot;left&quot;:&quot;&quot;,&quot;isLinked&quot;:true},&quot;caption_padding&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;top&quot;:&quot;&quot;,&quot;right&quot;:&quot;&quot;,&quot;bottom&quot;:&quot;&quot;,&quot;left&quot;:&quot;&quot;,&quot;isLinked&quot;:true},&quot;caption_padding_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;top&quot;:&quot;&quot;,&quot;right&quot;:&quot;&quot;,&quot;bottom&quot;:&quot;&quot;,&quot;left&quot;:&quot;&quot;,&quot;isLinked&quot;:true},&quot;caption_padding_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;top&quot;:&quot;&quot;,&quot;right&quot;:&quot;&quot;,&quot;bottom&quot;:&quot;&quot;,&quot;left&quot;:&quot;&quot;,&quot;isLinked&quot;:true},&quot;caption_space&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:0,&quot;sizes&quot;:[]},&quot;caption_space_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;caption_space_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]}}" data-widget_type="site-logo.default">
				<div class="elementor-widget-container">
							<div class="hfe-site-logo">
													<a data-elementor-open-lightbox=""  class='elementor-clickable' href="./">
							<div class="hfe-site-logo-set">           
				<div class="hfe-site-logo-container">
									<img class="hfe-site-logo-img elementor-animation-" width="100" height="100" decoding="async" fetchpriority="high" src="wp-content/uploads/elementor/thumbs/Abhishek-Pate-qey0d5hnbkg0rjubmk1jy12531q6iug8rg4sb5uu3s.png" alt="Abhishek Patel, CPA, PLLC Logo"/>
				</div>
			</div>
							</a>
						</div>  
							</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-66 elementor-top-column elementor-element elementor-element-22ff099" data-id="22ff099" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-90ba1a4 elementor-widget-tablet__width-initial elementor-widget-mobile__width-initial elementor-widget elementor-widget-text-editor" data-id="90ba1a4" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>Abhishek Patel, CPA, PLLC</p><p>Call Or Text </p><p>(860)984-2150</p>								</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-16 elementor-top-column elementor-element elementor-element-9322b4f" data-id="9322b4f" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-4191f7d elementor-align-right elementor-widget__width-initial elementor-tablet-align-right elementor-widget-tablet__width-initial elementor-widget-mobile__width-initial elementor-widget elementor-widget-button" data-id="4191f7d" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper">
					<a class="elementor-button elementor-button-link elementor-size-md" href="https://apcpa.imaginetime.com">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">Client Login</span>
					</span>
					</a>
				</div>
								</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				</div>
				</header>

			<main id="content">
			<div data-elementor-type="wp-page" data-elementor-id="34" class="elementor elementor-34">
						<section class="elementor-section elementor-top-section elementor-element elementor-element-5ed9a71d elementor-section-height-full elementor-section-content-bottom elementor-section-boxed elementor-section-height-default elementor-section-items-middle" data-id="5ed9a71d" data-element_type="section" data-e-type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-1ac2810a" data-id="1ac2810a" data-element_type="column" data-e-type="column" data-settings="{&quot;background_background&quot;:&quot;slideshow&quot;,&quot;background_slideshow_gallery&quot;:[{&quot;id&quot;:757,&quot;url&quot;:&quot;wp-content\/uploads\/2023\/09\/pexels-matthew-twin-9313987-1.jpg&quot;}],&quot;background_slideshow_slide_duration&quot;:5000,&quot;background_slideshow_slide_transition&quot;:&quot;fade&quot;,&quot;background_slideshow_transition_duration&quot;:500}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-bd8f959 elementor-widget-mobile__width-initial elementor-widget elementor-widget-heading" data-id="bd8f959" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-large">Serving with Integrity &amp; Excellence<br></h1>				</div>
				</div>
				<div class="elementor-element elementor-element-e100cf7 elementor-widget__width-initial elementor-widget-mobile__width-initial elementor-absolute elementor-widget elementor-widget-text-editor" data-id="e100cf7" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_position&quot;:&quot;absolute&quot;}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>Houston , Texas</p>								</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-79832e5" data-id="79832e5" data-element_type="column" data-e-type="column" data-settings="{&quot;background_background&quot;:&quot;gradient&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-cc4cfac elementor-widget__width-initial elementor-widget-mobile__width-initial elementor-mobile-align-start elementor-widget-tablet__width-initial elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="cc4cfac" data-element_type="widget" data-e-type="widget" data-widget_type="icon-list.default">
				<div class="elementor-widget-container">
							<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<i aria-hidden="true" class="fas fa-chevron-right"></i>						</span>
										<span class="elementor-icon-list-text">Tax Preparation &amp; Planning</span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<i aria-hidden="true" class="fas fa-chevron-right"></i>						</span>
										<span class="elementor-icon-list-text">IRS Representation</span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<i aria-hidden="true" class="fas fa-chevron-right"></i>						</span>
										<span class="elementor-icon-list-text">Accounting / Bookkeeping</span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<i aria-hidden="true" class="fas fa-chevron-right"></i>						</span>
										<span class="elementor-icon-list-text">Business Formations &amp; Consultation</span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<i aria-hidden="true" class="fas fa-chevron-right"></i>						</span>
										<span class="elementor-icon-list-text">Business Functions like Payroll , Accounts Payable &amp; Reconciliations</span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<i aria-hidden="true" class="fas fa-chevron-right"></i>						</span>
										<span class="elementor-icon-list-text">Financial Statements Preparation &amp; Analysis</span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<i aria-hidden="true" class="fas fa-chevron-right"></i>						</span>
										<span class="elementor-icon-list-text">Accounting Software Implementation</span>
									</li>
						</ul>
						</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-cdadff1 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="cdadff1" data-element_type="section" data-e-type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-0ead98f" data-id="0ead98f" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-9db11a4 elementor-widget elementor-widget-heading" data-id="9db11a4" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">Schedule free consultation</h2>				</div>
				</div>
				<div class="elementor-element elementor-element-66fbeca elementor-widget elementor-widget-heading" data-id="66fbeca" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">Business hours</h2>				</div>
				</div>
				<div class="elementor-element elementor-element-cd93538 elementor-widget elementor-widget-text-editor" data-id="cd93538" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>Mon To Fri&nbsp; 9:00 AM &#8211; 5:00 PM<br>Sat To Sun&nbsp; 10:00 AM &#8211; 6:00 PM</p>								</div>
				</div>
				<div class="elementor-element elementor-element-0511338 elementor-widget-mobile__width-initial elementor-widget__width-initial elementor-widget elementor-widget-shortcode" data-id="0511338" data-element_type="widget" data-e-type="widget" data-widget_type="shortcode.default">
				<div class="elementor-widget-container">
							<div class="elementor-shortcode"><!-- Calendly inline widget begin -->
<div class="calendly-inline-widget" data-url="https://calendly.com/apcpaus/free-consultation?hide_event_type_details=1&hide_gdpr_banner=1" style="min-width:320px;height:700px;"></div>
<!-- Calendly inline widget end --></div>
						</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-a605e8b" data-id="a605e8b" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-79a12c2 elementor-widget elementor-widget-heading" data-id="79a12c2" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">Send us a message</h2>				</div>
				</div>
				<div class="elementor-element elementor-element-6e95ca6 elementor-list-item-link-inline elementor-icon-list--layout-traditional elementor-widget elementor-widget-icon-list" data-id="6e95ca6" data-element_type="widget" data-e-type="widget" data-widget_type="icon-list.default">
				<div class="elementor-widget-container">
							<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
											<a href="tel:+18609842150">

												<span class="elementor-icon-list-icon">
							<i aria-hidden="true" class="fas fa-phone"></i>						</span>
										<span class="elementor-icon-list-text"> (860) 984-2150</span>
											</a>
									</li>
								<li class="elementor-icon-list-item">
											<a href="mailto:apatel@apcpa.us" target="_blank" rel="noopener noreferrer">

												<span class="elementor-icon-list-icon">
							<i aria-hidden="true" class="fas fa-mail-bulk"></i>						</span>
										<span class="elementor-icon-list-text"> <b>apatel@apcpa.us</b></span>
											</a>
									</li>
								<li class="elementor-icon-list-item">
											<a href="https://poplme.co/hash/xGXzN12v/1/s">

												<span class="elementor-icon-list-icon">
							<i aria-hidden="true" class="far fa-address-card"></i>						</span>
										<span class="elementor-icon-list-text">Click link for digital business card</span>
											</a>
									</li>
						</ul>
						</div>
				</div>
				<div class="elementor-element elementor-element-2328500 elementor-widget elementor-widget-qi_addons_for_elementor_contact_form_7" data-id="2328500" data-element_type="widget" data-e-type="widget" data-widget_type="qi_addons_for_elementor_contact_form_7.default">
				<div class="elementor-widget-container">
					<div class="qodef-shortcode qodef-m qodef-qi-contact-form-7">
	
<div class="wpcf7 no-js" id="wpcf7-f1135-p34-o1" lang="en-GB" dir="ltr" data-wpcf7-id="1135">
<div class="screen-reader-response"><p role="status" aria-live="polite" aria-atomic="true"></p> <ul></ul></div>
<form action="contact-handler.php" method="post" class="wpcf7-form <?php echo htmlspecialchars($cf7ClassStatus, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Contact form" novalidate="novalidate" data-status="<?php echo htmlspecialchars($cf7ClassStatus, ENT_QUOTES, 'UTF-8'); ?>">
<fieldset class="hidden-fields-container"><input type="hidden" name="_wpcf7" value="1135" /><input type="hidden" name="_wpcf7_version" value="6.2.6" /><input type="hidden" name="_wpcf7_locale" value="en_GB" /><input type="hidden" name="_wpcf7_unit_tag" value="wpcf7-f1135-p34-o1" /><input type="hidden" name="_wpcf7_container_post" value="34" /><input type="hidden" name="_wpcf7_posted_data_hash" value="" /><input type="hidden" name="_wpcf7_recaptcha_response" value="" />
</fieldset>
<label> Your Name (Required):
<span class="wpcf7-form-control-wrap" data-name="text-67"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" value="" type="text" name="text-67" /></span> </label>

<label> Email (Required):
<span class="wpcf7-form-control-wrap" data-name="email-37"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-email wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-email" aria-required="true" aria-invalid="false" value="" type="email" name="email-37" /></span></label>

<label> Phone Number (Required):
<span class="wpcf7-form-control-wrap" data-name="tel-908"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel" aria-required="true" aria-invalid="false" value="" type="tel" name="tel-908" /></span></label>

<label> How did you hear about us? (Required)</label>
<span class="wpcf7-form-control-wrap" data-name="checkbox-313"><span class="wpcf7-form-control wpcf7-checkbox wpcf7-validates-as-required"><span class="wpcf7-list-item first"><label><input type="checkbox" name="checkbox-313[]" value="Referral" /><span class="wpcf7-list-item-label">Referral</span></label></span><span class="wpcf7-list-item"><label><input type="checkbox" name="checkbox-313[]" value="Google" /><span class="wpcf7-list-item-label">Google</span></label></span><span class="wpcf7-list-item"><label><input type="checkbox" name="checkbox-313[]" value="Linkedin" /><span class="wpcf7-list-item-label">Linkedin</span></label></span><span class="wpcf7-list-item last"><label><input type="checkbox" name="checkbox-313[]" value="Other" /><span class="wpcf7-list-item-label">Other</span></label></span></span></span>

<label> What services can we help you with?</label>
<span class="wpcf7-form-control-wrap" data-name="textarea-902"><textarea cols="40" rows="10" maxlength="2000" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" name="textarea-902"></textarea></span>



<input class="wpcf7-form-control wpcf7-submit has-spinner" type="submit" value="Send Message" /><div class="wpcf7-response-output" aria-hidden="true"><?php echo htmlspecialchars($formNotice, ENT_QUOTES, 'UTF-8'); ?></div>
</form>
</div>
</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-42195064 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="42195064" data-element_type="section" data-e-type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-44e5951b" data-id="44e5951b" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-16fd71ab elementor-widget elementor-widget-heading" data-id="16fd71ab" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">About Me</h2>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-52351bb elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="52351bb" data-element_type="section" data-e-type="section">
						<div class="elementor-container elementor-column-gap-narrow">
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-2ce54bb6" data-id="2ce54bb6" data-element_type="column" data-e-type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-6a8e3d18 elementor-widget-mobile__width-initial elementor-widget elementor-widget-spacer" data-id="6a8e3d18" data-element_type="widget" data-e-type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
							<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
						</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-795cfde5" data-id="795cfde5" data-element_type="column" data-e-type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-1d70af2b elementor-widget-mobile__width-initial elementor-widget elementor-widget-text-editor" data-id="1d70af2b" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>I am a Certified Public Accountant licensed in the state of Texas. I have over 12 years experience in Accounting , Financial Analysis and Finance Application Implementation. I earned my Bachelor&#8217;s in Accounting with minor in Mathematics from Eastern Connecticut State University and Master&#8217;s in Accounting &amp; Taxation from University of Hartford. </p><p>I currently reside in Tomball (Houston) Texas with my beautiful wife and two wonderful kids. We enjoy travelling across the world and sports.</p>								</div>
				</div>
				<div class="elementor-element elementor-element-61e5a23 elementor-view-stacked elementor-shape-circle elementor-widget elementor-widget-icon" data-id="61e5a23" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<a class="elementor-icon elementor-animation-grow" href="tel:+18609842150">
			<i aria-hidden="true" class="fas fa-phone-alt"></i>			</a>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-d831bf8 elementor-widget elementor-widget-text-editor" data-id="d831bf8" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>Call me today to discuss your business needs</p>								</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-e9564fc elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="e9564fc" data-element_type="section" data-e-type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-5e239f9" data-id="5e239f9" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap">
							</div>
		</div>
					</div>
		</section>
				</div>
		
		</main>
		<footer itemtype="https://schema.org/WPFooter" itemscope="itemscope" id="colophon" role="contentinfo">
			<div class='footer-width-fixer'><style>.elementor-440 .elementor-element.elementor-element-6038d65 > .elementor-container > .elementor-column > .elementor-widget-wrap{align-content:center;align-items:center;}.elementor-440 .elementor-element.elementor-element-6038d65:not(.elementor-motion-effects-element-type-background), .elementor-440 .elementor-element.elementor-element-6038d65 > .elementor-motion-effects-container > .elementor-motion-effects-layer{background-color:#38383B;}.elementor-440 .elementor-element.elementor-element-6038d65{transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;margin-top:0px;margin-bottom:0px;padding:50px 50px 50px 50px;}.elementor-440 .elementor-element.elementor-element-6038d65 > .elementor-background-overlay{transition:background 0.3s, border-radius 0.3s, opacity 0.3s;}.elementor-widget-image .widget-image-caption{color:var( --e-global-color-text );font-family:var( --e-global-typography-text-font-family ), Sans-serif;font-size:var( --e-global-typography-text-font-size );font-weight:var( --e-global-typography-text-font-weight );text-transform:var( --e-global-typography-text-text-transform );font-style:var( --e-global-typography-text-font-style );text-decoration:var( --e-global-typography-text-text-decoration );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );}.elementor-440 .elementor-element.elementor-element-ca528aa{width:var( --container-widget-width, 43.998% );max-width:43.998%;--container-widget-width:43.998%;--container-widget-flex-grow:0;}.elementor-widget-text-editor{font-family:var( --e-global-typography-text-font-family ), Sans-serif;font-size:var( --e-global-typography-text-font-size );font-weight:var( --e-global-typography-text-font-weight );text-transform:var( --e-global-typography-text-text-transform );font-style:var( --e-global-typography-text-font-style );text-decoration:var( --e-global-typography-text-text-decoration );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );color:var( --e-global-color-text );}.elementor-widget-text-editor.elementor-drop-cap-view-stacked .elementor-drop-cap{background-color:var( --e-global-color-primary );}.elementor-widget-text-editor.elementor-drop-cap-view-framed .elementor-drop-cap, .elementor-widget-text-editor.elementor-drop-cap-view-default .elementor-drop-cap{color:var( --e-global-color-primary );border-color:var( --e-global-color-primary );}.elementor-440 .elementor-element.elementor-element-38c8651 > .elementor-widget-container{margin:1px 1px 1px 1px;padding:0px 0px 0px 0px;}.elementor-440 .elementor-element.elementor-element-38c8651{font-family:"Montserrat", Sans-serif;font-size:22px;font-weight:700;text-transform:none;font-style:normal;text-decoration:none;line-height:1.5em;letter-spacing:0px;color:#EEF0F2;}.elementor-440 .elementor-element.elementor-element-2d744ae{font-family:"Montserrat", Sans-serif;font-size:16px;font-weight:300;text-transform:none;font-style:normal;text-decoration:none;line-height:1em;letter-spacing:0px;color:#F2F4F7;}.elementor-440 .elementor-element.elementor-element-397a925{--grid-template-columns:repeat(0, auto);--grid-column-gap:5px;--grid-row-gap:0px;}.elementor-440 .elementor-element.elementor-element-397a925 .elementor-widget-container{text-align:left;}.elementor-440 .elementor-element.elementor-element-6ffd0f2{font-family:"Montserrat", Sans-serif;font-size:8px;font-weight:300;text-transform:none;font-style:normal;text-decoration:none;line-height:1.5em;letter-spacing:0px;color:#F2F5F9;}@media(max-width:1024px){.elementor-widget-image .widget-image-caption{font-size:var( --e-global-typography-text-font-size );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );}.elementor-widget-text-editor{font-size:var( --e-global-typography-text-font-size );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );}.elementor-440 .elementor-element.elementor-element-38c8651{font-size:14px;}.elementor-440 .elementor-element.elementor-element-2d744ae{font-size:14px;}.elementor-440 .elementor-element.elementor-element-6ffd0f2{font-size:14px;}}@media(max-width:767px){.elementor-widget-image .widget-image-caption{font-size:var( --e-global-typography-text-font-size );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );}.elementor-widget-text-editor{font-size:var( --e-global-typography-text-font-size );line-height:var( --e-global-typography-text-line-height );letter-spacing:var( --e-global-typography-text-letter-spacing );}.elementor-440 .elementor-element.elementor-element-38c8651{font-size:16px;}}</style>		<div data-elementor-type="wp-post" data-elementor-id="440" class="elementor elementor-440">
						<section class="elementor-section elementor-top-section elementor-element elementor-element-6038d65 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="6038d65" data-element_type="section" data-e-type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-f68b8e7" data-id="f68b8e7" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-ca528aa elementor-widget__width-initial elementor-widget elementor-widget-image" data-id="ca528aa" data-element_type="widget" data-e-type="widget" data-widget_type="image.default">
				<div class="elementor-widget-container">
															<img alt="Scan QR code for Abhishek Patel CPA digital business card" loading="lazy" decoding="async" class="attachment-medium size-medium wp-image-1165" height="300" sizes="(max-width: 300px) 100vw, 300px" src="wp-content/uploads/2023/08/PHOTO-2023-10-05-22-08-20-300x300.jpg" srcset="wp-content/uploads/2023/08/PHOTO-2023-10-05-22-08-20-300x300.jpg 300w, wp-content/uploads/2023/08/PHOTO-2023-10-05-22-08-20-150x150.jpg 150w, wp-content/uploads/2023/08/PHOTO-2023-10-05-22-08-20.jpg 555w" width="300">															</div>
				</div>
				<div class="elementor-element elementor-element-38c8651 elementor-widget elementor-widget-text-editor" data-id="38c8651" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<h6><em style="color: inherit; font-family: 'Josefin Sans', sans-serif; font-size: 1rem; letter-spacing: 0px;">Scan QR code for digital business card</em></h6>								</div>
				</div>
				<div class="elementor-element elementor-element-2d744ae elementor-widget elementor-widget-text-editor" data-id="2d744ae" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<h3><strong>Abhishek Patel, CPA, PLLC</strong></h3><p><b>Phone</b> &#8211; (860) 984-2150</p><p><b>Address</b> &#8211; 13314 Columbia Key Dr, Tomball, TX 77377</p><p>* In person meeting by appointment only</p>								</div>
				</div>
				<div class="elementor-element elementor-element-397a925 e-grid-align-left elementor-shape-rounded elementor-grid-0 elementor-widget elementor-widget-social-icons" data-id="397a925" data-element_type="widget" data-e-type="widget" data-widget_type="social-icons.default">
				<div class="elementor-widget-container">
							<div class="elementor-social-icons-wrapper elementor-grid">
							<span class="elementor-grid-item">
					<a class="elementor-icon elementor-social-icon elementor-social-icon-linkedin elementor-animation-grow elementor-repeater-item-9c211d6" href="https://www.linkedin.com/in/abhishek-patel-cpa-msat-81194823" target="_blank" rel="noopener noreferrer" aria-label="Abhishek Patel on LinkedIn">
						<span class="elementor-screen-only">Linkedin</span>
						<i aria-hidden="true" class="fab fa-linkedin"></i>					</a>
				</span>
					</div>
						</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-15728ca" data-id="15728ca" data-element_type="column" data-e-type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-e5fd52e elementor-widget elementor-widget-google_maps" data-id="e5fd52e" data-element_type="widget" data-e-type="widget" data-widget_type="google_maps.default">
				<div class="elementor-widget-container">
							<div class="elementor-custom-embed">
			<iframe loading="lazy"
					src="https://maps.google.com/maps?q=13314%20Columbia%20Key%20Dr%2C%20Tomball%2C%20TX%2077377&#038;t=m&#038;z=10&#038;output=embed&#038;iwloc=near"
					title="13314 Columbia Key Dr, Tomball, TX 77377"
					aria-label="13314 Columbia Key Dr, Tomball, TX 77377"
			></iframe>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-6ffd0f2 elementor-widget elementor-widget-text-editor" data-id="6ffd0f2" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>@2023 All rights reserved</p>								</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				</div>
		</div>		</footer>
	</div><!-- #page -->
			<script>
				( () => {
					const lazyloadRunObserver = () => {
						const lazyloadBackgrounds = document.querySelectorAll( `.e-con.e-parent:not(.e-lazyloaded)` );
						const lazyloadBackgroundObserver = new IntersectionObserver( ( entries ) => {
							entries.forEach( ( entry ) => {
								if ( entry.isIntersecting ) {
									let lazyloadBackground = entry.target;
									if( lazyloadBackground ) {
										lazyloadBackground.classList.add( 'e-lazyloaded' );
									}
									lazyloadBackgroundObserver.unobserve( entry.target );
								}
							});
						}, { rootMargin: '200px 0px 200px 0px' } );
						lazyloadBackgrounds.forEach( ( lazyloadBackground ) => {
							lazyloadBackgroundObserver.observe( lazyloadBackground );
						} );
					};
					const events = [
						'DOMContentLoaded',
						'elementor/lazyload/observe',
					];
					events.forEach( ( event ) => {
						document.addEventListener( event, lazyloadRunObserver );
					} );
				} )();
			</script>
			<link rel='stylesheet' id='widget-image-css' href='wp-content/plugins/elementor/assets/css/widget-image.min.css?ver=4.4.3' media='all' />
<link rel='stylesheet' id='widget-social-icons-css' href='wp-content/plugins/elementor/assets/css/widget-social-icons.min.css?ver=4.4.3' media='all' />
<link rel='stylesheet' id='e-apple-webkit-css' href='wp-content/plugins/elementor/assets/css/conditionals/apple-webkit.min.css?ver=4.4.3' media='all' />
<link rel='stylesheet' id='widget-google_maps-css' href='wp-content/plugins/elementor/assets/css/widget-google_maps.min.css?ver=4.4.3' media='all' />
<script id="jquery-core-js" src="https://apcpa.us/wp-includes/js/jquery/jquery.min.js?ver=3.7.1"></script>
<script id="jquery-migrate-js" src="https://apcpa.us/wp-includes/js/jquery/jquery-migrate.min.js?ver=3.6.0"></script>
<script id="jquery-js-after">
!function($){"use strict";$(document).ready(function(){$(this).scrollTop()>100&&$(".hfe-scroll-to-top-wrap").removeClass("hfe-scroll-to-top-hide"),$(window).scroll(function(){$(this).scrollTop()<100?$(".hfe-scroll-to-top-wrap").fadeOut(300):$(".hfe-scroll-to-top-wrap").fadeIn(300)}),$(".hfe-scroll-to-top-wrap").on("click",function(){$("html, body").animate({scrollTop:0},300);return!1})})}(jQuery);
!function($){'use strict';$(document).ready(function(){var bar=$('.hfe-reading-progress-bar');if(!bar.length)return;$(window).on('scroll',function(){var s=$(window).scrollTop(),d=$(document).height()-$(window).height(),p=d? s/d*100:0;bar.css('width',p+'%')});});}(jQuery);
//# sourceURL=jquery-js-after
</script>
<script id="wp-hooks-js" src="wp-includes/js/dist/hooks.min.js?ver=f0f188028580e8dc1255"></script>
<script id="wp-i18n-js" src="wp-includes/js/dist/i18n.min.js?ver=1dfe7db3940c23ea9216"></script>
<script id="wp-i18n-js-after">
wp.i18n.setLocaleData( { 'text direction\u0004ltr': [ 'ltr' ] } );
//# sourceURL=wp-i18n-js-after
</script>
<script id="swv-js" src="wp-content/plugins/contact-form-7/includes/swv/js/index.js?ver=6.2.6"></script>
<script id="contact-form-7-js-before">
var wpcf7 = {
    "api": {
        "root": "contact-handler.php?route=",
        "namespace": "contact-form-7\/v1"
    },
    "cached": 0
};
//# sourceURL=contact-form-7-js-before
</script>
<script id="contact-form-7-js" src="wp-content/plugins/contact-form-7/includes/js/index.js?ver=6.2.6"></script>
<script id="elementor-webpack-runtime-js" src="wp-content/plugins/elementor/assets/js/webpack.runtime.min.js?ver=4.4.3"></script>
<script id="elementor-frontend-modules-js" src="wp-content/plugins/elementor/assets/js/frontend-modules.min.js?ver=4.4.3"></script>
<script id="jquery-ui-core-js-before">
jQuery.uiBackCompat = true;
//# sourceURL=jquery-ui-core-js-before
</script>
<script id="jquery-ui-core-js" src="wp-includes/js/jquery/ui/core.min.js?ver=1.14.2"></script>
<script id="elementor-frontend-js-before">
var elementorFrontendConfig = {"environmentMode":{"edit":false,"wpPreview":false,"isScriptDebug":false},"i18n":{"shareOnFacebook":"Share on Facebook","shareOnX":"Share on X","pinIt":"Pin it","download":"Download","downloadImage":"Download image","fullscreen":"Fullscreen","zoom":"Zoom","share":"Share","playVideo":"Play Video","previous":"Previous","next":"Next","close":"Close","a11yCarouselPrevSlideMessage":"Previous slide","a11yCarouselNextSlideMessage":"Next slide","a11yCarouselFirstSlideMessage":"This is the first slide","a11yCarouselLastSlideMessage":"This is the last slide","a11yCarouselPaginationBulletMessage":"Go to slide"},"is_rtl":false,"breakpoints":{"xs":0,"sm":480,"md":768,"lg":1025,"xl":1440,"xxl":1600},"responsive":{"breakpoints":{"mobile":{"label":"Mobile Portrait","value":767,"default_value":767,"direction":"max","is_enabled":true},"mobile_extra":{"label":"Mobile Landscape","value":880,"default_value":880,"direction":"max","is_enabled":false},"tablet":{"label":"Tablet Portrait","value":1024,"default_value":1024,"direction":"max","is_enabled":true},"tablet_extra":{"label":"Tablet Landscape","value":1200,"default_value":1200,"direction":"max","is_enabled":false},"laptop":{"label":"Laptop","value":1366,"default_value":1366,"direction":"max","is_enabled":false},"widescreen":{"label":"Widescreen","value":2400,"default_value":2400,"direction":"min","is_enabled":false}},"hasCustomBreakpoints":false},"version":"4.4.3","is_static":false,"experimentalFeatures":{"additional_custom_breakpoints":true,"hello-theme-header-footer":true,"e_mcp_revision_snapshots":true,"landing-pages":true,"import-export-customization":true},"urls":{"assets":"wp-content\/plugins\/elementor\/assets\/","ajaxurl":"contact-handler.php","uploadUrl":"wp-content\/uploads"},"nonces":{"floatingButtonsClickTracking":"2a307b9778","atomicFormsSendForm":"ba558f8439"},"swiperClass":"swiper","settings":{"page":[],"editorPreferences":[]},"kit":{"body_background_background":"classic","active_breakpoints":["viewport_mobile","viewport_tablet"],"global_image_lightbox":"yes","lightbox_enable_counter":"yes","lightbox_enable_fullscreen":"yes","lightbox_enable_zoom":"yes","lightbox_enable_share":"yes","lightbox_title_src":"title","lightbox_description_src":"description","hello_header_logo_type":"title","hello_header_menu_layout":"horizontal"},"post":{"id":34,"title":"Abhishek%20Patel%2C%20CPA%2C%20PLLC%20%E2%80%93%20Abhishek%20Patel%2C%20CPA%2C%20PLLC","excerpt":"","featuredImage":false}};
//# sourceURL=elementor-frontend-js-before
</script>
<script id="elementor-frontend-js" src="wp-content/plugins/elementor/assets/js/frontend.min.js?ver=4.4.3"></script>
<script id="swiper-js" src="wp-content/plugins/qi-addons-for-elementor/assets/plugins/swiper/8.4.5/swiper.min.js?ver=8.4.5"></script>
<script id="qi-addons-for-elementor-script-js-extra">
var qodefQiAddonsGlobal = {"vars":{"adminBarHeight":0,"iconArrowLeft":"\u003Csvg  xmlns=\"http://www.w3.org/2000/svg\" x=\"0px\" y=\"0px\" viewBox=\"0 0 34.2 32.3\" xml:space=\"preserve\" style=\"stroke-width: 2;\"\u003E\u003Cline x1=\"0.5\" y1=\"16\" x2=\"33.5\" y2=\"16\"/\u003E\u003Cline x1=\"0.3\" y1=\"16.5\" x2=\"16.2\" y2=\"0.7\"/\u003E\u003Cline x1=\"0\" y1=\"15.4\" x2=\"16.2\" y2=\"31.6\"/\u003E\u003C/svg\u003E","iconArrowRight":"\u003Csvg  xmlns=\"http://www.w3.org/2000/svg\" x=\"0px\" y=\"0px\" viewBox=\"0 0 34.2 32.3\" xml:space=\"preserve\" style=\"stroke-width: 2;\"\u003E\u003Cline x1=\"0\" y1=\"16\" x2=\"33\" y2=\"16\"/\u003E\u003Cline x1=\"17.3\" y1=\"0.7\" x2=\"33.2\" y2=\"16.5\"/\u003E\u003Cline x1=\"17.3\" y1=\"31.6\" x2=\"33.5\" y2=\"15.4\"/\u003E\u003C/svg\u003E","iconClose":"\u003Csvg  xmlns=\"http://www.w3.org/2000/svg\" x=\"0px\" y=\"0px\" viewBox=\"0 0 9.1 9.1\" xml:space=\"preserve\"\u003E\u003Cg\u003E\u003Cpath d=\"M8.5,0L9,0.6L5.1,4.5L9,8.5L8.5,9L4.5,5.1L0.6,9L0,8.5L4,4.5L0,0.6L0.6,0L4.5,4L8.5,0z\"/\u003E\u003C/g\u003E\u003C/svg\u003E","sliderToken":"e369c41a6749ec382d3c"}};
//# sourceURL=qi-addons-for-elementor-script-js-extra
</script>
<script id="qi-addons-for-elementor-script-js" src="wp-content/plugins/qi-addons-for-elementor/assets/js/main.min.js?ver=1.11.5"></script>
<script id="hello-theme-frontend-js" src="wp-content/themes/hello-elementor/assets/js/hello-frontend.js?ver=3.5.2"></script>
<script id="qi-addons-for-elementor-elementor-js" src="wp-content/plugins/qi-addons-for-elementor/inc/plugins/elementor/assets/js/elementor.min.js?ver=7.2"></script>
</body>
</html> 


<!-- Page cached by LiteSpeed Cache 7.9.4 on 2026-12-09 11:08:00 -->