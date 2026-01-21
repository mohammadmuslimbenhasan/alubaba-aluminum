<?php /*a:5:{s:73:"D:\wwwroot\china.alubaba-aluminum.com\app\index\view\arctype\product.html";i:1768873214;s:69:"D:\wwwroot\china.alubaba-aluminum.com\app\index\view\common\head.html";i:1768873040;s:69:"D:\wwwroot\china.alubaba-aluminum.com\app\index\view\common\lang.html";i:1768873282;s:69:"D:\wwwroot\china.alubaba-aluminum.com\app\index\view\common\page.html";i:1692711832;s:71:"D:\wwwroot\china.alubaba-aluminum.com\app\index\view\common\footer.html";i:1768874635;}*/ ?>
<!DOCTYPE html>
<html lang="en-US">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlentities($type['title']); ?>_<?php echo htmlentities($syscon['webname']); ?></title>
  <meta name="keywords" content="<?php echo htmlentities($type['title']); ?>,<?php echo htmlentities($type['keywords']); ?>,<?php echo htmlentities($syscon['keywords']); ?>" />
  <meta name="description" content="<?php echo htmlentities($syscon['description']); ?>" />
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/themes/astra/assets/css/minified/main.min.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/themes/astra/assets/css/minified/style.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/themes/astra/assets/css/minified/style-inline.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/plugins/elementor/assets/css/frontend.min.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/themes/astra/assets/css/minified/frontend-inline-pic.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/plugins/elementor/assets/css/widget-accordion.min.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/plugins/elementor/assets/lib/font-awesome/css/fontawesome.min.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/plugins/elementor/assets/lib/font-awesome/css/solid.min.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/lang/lang.css'>
  <script>
    (function () {
      // 假设当前语言变量保存在全局的 langCode 变量中，或通过 lang 属性读取
      function getCurrentPageLanguage() {
        // 优先从 html lang 属性读取
        const code = document.documentElement.lang || document.documentElement.getAttribute('lang');
        return code || 'en';
      }
      // 将 API 暴露到全局，方便外部调用
      window.getCurrentPageLanguage = getCurrentPageLanguage;
    })();
  </script>
</head>

<body
  class="wp-singular page-template-default page page-id-11 wp-custom-logo wp-embed-responsive wp-theme-astra ehf-template-astra ehf-stylesheet-astra ast-header-break-point ast-page-builder-template ast-no-sidebar astra-4.11.13 ast-single-post ast-replace-site-logo-transparent ast-inherit-site-logo-transparent ast-theme-transparent-header ast-hfb-header elementor-default elementor-kit-4 elementor-page elementor-page-11">
  <div class="hfeed site" id="page">
    <header
  class="site-header header-main-layout-1 ast-primary-menu-enabled ast-logo-title-inline ast-hide-custom-menu-mobile ast-builder-menu-toggle-icon ast-mobile-header-inline"
  id="masthead" itemscope="itemscope" itemid="#masthead">
  <div id="ast-desktop-header" data-toggle-type="dropdown">
    <div class="ast-main-header-wrap main-header-bar-wrap ">
      <div class="ast-primary-header-bar ast-primary-header main-header-bar site-header-focus-item"
        data-section="section-primary-header-builder">
        <div class="site-primary-header-wrap ast-builder-grid-row-container site-header-focus-item ast-container"
          data-section="section-primary-header-builder">
          <div class="ast-builder-grid-row ast-builder-grid-row-has-sides ast-grid-center-col-layout">
            <div class="site-header-primary-section-left site-header-section ast-flex site-header-section-left">
              <div class="ast-builder-layout-element ast-flex site-header-focus-item" data-section="title_tagline">
                <div class="site-branding ast-site-identity" itemscope="itemscope">
                  <span class="site-logo-img"><a href="<?php echo htmlentities($syscon['basehost']); ?>" class="custom-logo-link transparent-custom-logo" rel="home"
                      itemprop="url" aria-label="Construction Company"><img width="996" height="296" src="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($pic['logo']); ?>"
                        class="custom-logo" alt="<?php echo htmlentities($syscon['short']); ?>" decoding="async"></a></span>
                </div>
                <!-- .site-branding -->
              </div>
              <div
                class="site-header-primary-section-left-center site-header-section ast-flex ast-grid-left-center-section">
              </div>
            </div>
            <div class="site-header-primary-section-center site-header-section ast-flex ast-grid-section-center">
              <div class="ast-builder-layout-element ast-flex site-header-focus-item ast-header-html-1"
                data-section="section-hb-html-1">
                <div class="ast-header-html inner-link-style-">
                  <div class="ast-builder-html-element">
                    <p>Make a call: <?php echo htmlentities($syscon['tell']); ?></p>
                  </div>
                </div>
              </div>
            </div>
            <div class="yuyan">

  <div class="lang-selector" id="langSelector" aria-label="Language selector">
    <button class="lang-trigger" id="langTrigger" aria-haspopup="true" aria-expanded="false">
      <span class="flag-chip" id="triggerFlag" aria-label="Current language flag"><span class="flag-emoji"
          aria-label="UK flag" style="font-size:16px;"> <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/en.svg"></span></span>
      <span class="code" id="triggerCode">EN</span>
    </button>

    <!-- 下拉菜单 -->
    <div class="lang-menu" id="langMenu" role="menu" aria-label="Language list">

      <ul class="lang-list" id="langList">
        <!-- English (UK flag emoji) -->
        <li class="lang-item" data-code="en" data-name="English" role="menuitem">
          <a href="javascript:translate.changeLanguage('english');">
            <span class="flag-svg" aria-label="Arabic flag">
              <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/en.svg">
            </span>
            <span class="name">English</span>
          </a>
        </li>

        <!-- Arabic -->
        <li class="lang-item" data-code="ar" data-name="Arabic" role="menuitem">
          <a href="javascript:translate.changeLanguage('arabic');">
            <span class="flag-svg" aria-label="Arabic flag">
              <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/ar.svg">
            </span>
            <span class="name">Arabic</span>
          </a>
        </li>

        <!-- Dutch -->
        <li class="lang-item" data-code="nl" data-name="Dutch" role="menuitem">
          <a href="javascript:translate.changeLanguage('dutch');">
            <span class="flag-svg" aria-label="Dutch flag">
              <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/nl.svg">
            </span>
            <span class="name">Dutch</span></a>
        </li>

        <!-- French -->
        <li class="lang-item" data-code="fr" data-name="French" role="menuitem">
          <a href="javascript:translate.changeLanguage('french');">
            <span class="flag-svg" aria-label="French flag">
              <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/fr.svg">
            </span>
            <span class="name">French</span></a>
        </li>

        <!-- German -->
        <li class="lang-item" data-code="de" data-name="German" role="menuitem">
          <a href="javascript:translate.changeLanguage('deutsch');">
            <span class="flag-svg" aria-label="German flag">
              <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/de.svg">
            </span>
            <span class="name">German</span></a>
        </li>

        <!-- Greek -->
        <li class="lang-item" data-code="el" data-name="Greek" role="menuitem">
          <a href="javascript:translate.changeLanguage('greek');">
            <span class="flag-svg" aria-label="Greek flag">
              <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/el.svg">
            </span>
            <span class="name">Greek</span></a>
        </li>

        <!-- Hebrew -->
        <li class="lang-item" data-code="he" data-name="Hebrew" role="menuitem">
          <a href="javascript:translate.changeLanguage('hebrew');">
            <span class="flag-svg" aria-label="Hebrew flag">
              <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/iw.svg">
            </span>
            <span class="name">Hebrew</span></a>
        </li>

        <li class="lang-item" data-code="hi" data-name="Hindi" role="menuitem">
          <a href="javascript:translate.changeLanguage('hindi');">
            <span class="flag-svg" aria-label="Hebrew flag">
              <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/hi.svg">
            </span>
            <span class="name">Hindi</span></a>
        </li>

        <li class="lang-item" data-code="it" data-name="Italian" role="menuitem">
          <a href="javascript:translate.changeLanguage('italian');">
            <span class="flag-svg" aria-label="Hebrew flag">
              <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/it.svg">
            </span>
            <span class="name">Italian</span></a>
        </li>

        <li class="lang-item" data-code="ja" data-name="Japanese" role="menuitem">
          <a href="javascript:translate.changeLanguage('japanese');">
            <span class="flag-svg" aria-label="Hebrew flag">
              <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/ja.svg">
            </span>
            <span class="name">Japanese</span></a>
        </li>
      </ul>
    </div>
  </div>
</div>

            <!-- <div class="site-header-primary-section-right site-header-section ast-flex ast-grid-right-section">
              <div
                class="site-header-primary-section-right-center site-header-section ast-flex ast-grid-right-center-section">
              </div>
              <div class="ast-builder-layout-element ast-flex site-header-focus-item"
                data-section="section-hb-social-icons-1">
                <div class="ast-header-social-1-wrap ast-header-social-wrap">
                  <div
                    class="header-social-inner-wrap element-social-inner-wrap social-show-label-false ast-social-color-type-custom ast-social-stack-none ast-social-element-style-filled">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($syscon['headurl1']); ?>" aria-label="Facebook" target="_blank" rel="noopener noreferrer"
                      style="--color: #557dbc; --background-color: transparent;"
                      class="ast-builder-social-element ast-inline-flex ast-facebook header-social-item"><span
                        aria-hidden="true" class="ahfb-svg-iconset ast-inline-flex svg-baseline"><svg
                          xmlns='http://www.w3.org/2000/svg' viewbox='0 0 448 512'>
                          <path
                            d='M400 32H48A48 48 0 0 0 0 80v352a48 48 0 0 0 48 48h137.25V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.27c-30.81 0-40.42 19.12-40.42 38.73V256h68.78l-11 71.69h-57.78V480H400a48 48 0 0 0 48-48V80a48 48 0 0 0-48-48z'>
                          </path>
                        </svg></span></a>
                    <a href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($syscon['headurl2']); ?>" aria-label="Twitter" target="_blank" rel="noopener noreferrer"
                      style="--color: #7acdee; --background-color: transparent;"
                      class="ast-builder-social-element ast-inline-flex ast-twitter header-social-item"><span
                        aria-hidden="true" class="ahfb-svg-iconset ast-inline-flex svg-baseline"><svg
                          xmlns='http://www.w3.org/2000/svg' viewbox='0 0 512 512'>
                          <path
                            d='M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z'>
                          </path>
                        </svg></span></a>
                    <a href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($syscon['headurl3']); ?>" aria-label="Instagram" target="_blank" rel="noopener noreferrer"
                      style="--color: #8a3ab9; --background-color: transparent;"
                      class="ast-builder-social-element ast-inline-flex ast-instagram header-social-item"><span
                        aria-hidden="true" class="ahfb-svg-iconset ast-inline-flex svg-baseline"><svg
                          xmlns='http://www.w3.org/2000/svg' viewbox='0 0 448 512'>
                          <path
                            d='M224,202.66A53.34,53.34,0,1,0,277.36,256,53.38,53.38,0,0,0,224,202.66Zm124.71-41a54,54,0,0,0-30.41-30.41c-21-8.29-71-6.43-94.3-6.43s-73.25-1.93-94.31,6.43a54,54,0,0,0-30.41,30.41c-8.28,21-6.43,71.05-6.43,94.33S91,329.26,99.32,350.33a54,54,0,0,0,30.41,30.41c21,8.29,71,6.43,94.31,6.43s73.24,1.93,94.3-6.43a54,54,0,0,0,30.41-30.41c8.35-21,6.43-71.05,6.43-94.33S357.1,182.74,348.75,161.67ZM224,338a82,82,0,1,1,82-82A81.9,81.9,0,0,1,224,338Zm85.38-148.3a19.14,19.14,0,1,1,19.13-19.14A19.1,19.1,0,0,1,309.42,189.74ZM400,32H48A48,48,0,0,0,0,80V432a48,48,0,0,0,48,48H400a48,48,0,0,0,48-48V80A48,48,0,0,0,400,32ZM382.88,322c-1.29,25.63-7.14,48.34-25.85,67s-41.4,24.63-67,25.85c-26.41,1.49-105.59,1.49-132,0-25.63-1.29-48.26-7.15-67-25.85s-24.63-41.42-25.85-67c-1.49-26.42-1.49-105.61,0-132,1.29-25.63,7.07-48.34,25.85-67s41.47-24.56,67-25.78c26.41-1.49,105.59-1.49,132,0,25.63,1.29,48.33,7.15,67,25.85s24.63,41.42,25.85,67.05C384.37,216.44,384.37,295.56,382.88,322Z'>
                          </path>
                        </svg></span></a>
                    <a href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($syscon['headurl4']); ?>" aria-label="Linkedin" target="_blank" rel="noopener noreferrer"
                      style="--color: #1c86c6; --background-color: transparent;"
                      class="ast-builder-social-element ast-inline-flex ast-linkedin header-social-item"><span
                        aria-hidden="true" class="ahfb-svg-iconset ast-inline-flex svg-baseline"><svg
                          xmlns='http://www.w3.org/2000/svg' viewbox='0 0 448 512'>
                          <path
                            d='M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z'>
                          </path>
                        </svg></span></a>
                  </div>
                </div>
              </div>
            </div> -->
          </div>
        </div>
      </div>
    </div>
    <div class="ast-below-header-wrap  ">
      <div class="ast-below-header-bar ast-below-header  site-header-focus-item"
        data-section="section-below-header-builder">
        <div class="site-below-header-wrap ast-builder-grid-row-container site-header-focus-item ast-container"
          data-section="section-below-header-builder">
          <div class="ast-builder-grid-row ast-builder-grid-row-has-sides ast-builder-grid-row-no-center">
            <div class="site-header-below-section-left site-header-section ast-flex site-header-section-left">
              <div
                class="ast-builder-menu-1 ast-builder-menu ast-flex ast-builder-menu-1-focus-item ast-builder-layout-element site-header-focus-item"
                data-section="section-hb-menu-1">
                <div class="ast-main-header-bar-alignment">
                  <div class="main-header-bar-navigation">
                    <nav class="site-navigation ast-flex-grow-1 navigation-accessibility site-header-focus-item"
                      id="primary-site-navigation-desktop" aria-label="Primary Site Navigation" itemscope="itemscope">
                      <div class="main-navigation ast-inline-flex">
                        <ul id="ast-hf-menu-1"
                          class="main-header-menu ast-menu-shadow ast-nav-menu ast-flex  submenu-with-border stack-on-mobile">
                          <li
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home page_item page-item-7 current_page_item <?php if($topid == 0): ?> current-menu-item<?php endif; ?>">
                            <a href="<?php echo htmlentities($syscon['basehost']); ?>/" aria-current="page" class="menu-link">Home</a>
                          </li>
                          <?php foreach($nav as $key => $item): ?>
                          <li
                            class="menu-item menu-item-type-post_type menu-item-object-page <?php if($topid == $item['id']): ?> current-menu-item<?php endif; ?>">
                            <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item['url']); ?>.html" class="menu-link"><?php echo htmlentities($item['title']); ?></a>
                          </li>
                          <?php endforeach; ?>
                        </ul>
                      </div>
                    </nav>
                  </div>
                </div>
              </div>
            </div>
            <div class="site-header-below-section-right site-header-section ast-flex ast-grid-right-section">
              <div class="ast-builder-layout-element ast-flex site-header-focus-item ast-header-button-1"
                data-section="section-hb-button-1">
                <div class="ast-builder-button-wrap ast-builder-button-size-"><a class="ast-custom-button-link"
                    href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($arctypes[7]['url']); ?>.html" target="_self" role="button" aria-label="Get A Quote">
                    <div class="ast-custom-button">Get A Quote</div>
                  </a><a class="menu-link" href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($arctypes[7]['url']); ?>.html" target="_self">Get A Quote</a></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div> <!-- Main Header Bar Wrap -->
  <!-- 手机站导航 -->
  <div id="ast-mobile-header" class="ast-mobile-header-wrap " data-type="dropdown">
    <div class="ast-main-header-wrap main-header-bar-wrap">
      <div
        class="ast-primary-header-bar ast-primary-header main-header-bar site-primary-header-wrap site-header-focus-item ast-builder-grid-row-layout-default ast-builder-grid-row-tablet-layout-default ast-builder-grid-row-mobile-layout-default"
        data-section="section-primary-header-builder">
        <div class="ast-builder-grid-row ast-builder-grid-row-has-sides ast-builder-grid-row-no-center">
          <div class="site-header-primary-section-left site-header-section ast-flex site-header-section-left">
            <div class="ast-builder-layout-element ast-flex site-header-focus-item" data-section="title_tagline">
              <div class="site-branding ast-site-identity" itemtype="https://schema.org/Organization"
                itemscope="itemscope">
                <span class="site-logo-img"><a href="<?php echo htmlentities($syscon['basehost']); ?>" class="custom-logo-link transparent-custom-logo" rel="home"
                    itemprop="url" aria-label="Construction Company"><img width="996" height="296" src="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($pic['logom']); ?>"
                      class="custom-logo" alt="<?php echo htmlentities($syscon['short']); ?>" decoding="async"></a></span>
              </div>
              <!-- .site-branding -->
            </div>
          </div>
          <div class="site-header-primary-section-right site-header-section ast-flex ast-grid-right-section">
            <div class="ast-builder-layout-element ast-flex site-header-focus-item"
              data-section="section-header-mobile-trigger">
              <div class="ast-button-wrap">
                <button type="button" class="menu-toggle main-header-menu-toggle ast-mobile-menu-trigger-minimal"
                  aria-expanded="false" aria-label="Main menu toggle">
                  <span class="screen-reader-text">Main Menu</span>
                  <span class="mobile-menu-toggle-icon">
                    <span aria-hidden="true" class="ahfb-svg-iconset ast-inline-flex svg-baseline"><svg
                        class='ast-mobile-svg ast-menu-svg' fill='currentColor' version='1.1'
                        xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewbox='0 0 24 24'>
                        <path
                          d='M3 13h18c0.552 0 1-0.448 1-1s-0.448-1-1-1h-18c-0.552 0-1 0.448-1 1s0.448 1 1 1zM3 7h18c0.552 0 1-0.448 1-1s-0.448-1-1-1h-18c-0.552 0-1 0.448-1 1s0.448 1 1 1zM3 19h18c0.552 0 1-0.448 1-1s-0.448-1-1-1h-18c-0.552 0-1 0.448-1 1s0.448 1 1 1z'>
                        </path>
                      </svg></span><span aria-hidden="true" class="ahfb-svg-iconset ast-inline-flex svg-baseline"><svg
                        class='ast-mobile-svg ast-close-svg' fill='currentColor' version='1.1'
                        xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewbox='0 0 24 24'>
                        <path
                          d='M5.293 6.707l5.293 5.293-5.293 5.293c-0.391 0.391-0.391 1.024 0 1.414s1.024 0.391 1.414 0l5.293-5.293 5.293 5.293c0.391 0.391 1.024 0.391 1.414 0s0.391-1.024 0-1.414l-5.293-5.293 5.293-5.293c0.391-0.391 0.391-1.024 0-1.414s-1.024-0.391-1.414 0l-5.293 5.293-5.293-5.293c-0.391-0.391-1.024-0.391-1.414 0s-0.391 1.024 0 1.414z'>
                        </path>
                      </svg></span> </span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- 手机站导航菜单 -->
    <div class="ast-mobile-header-content content-align-flex-start ">
      <div
        class="ast-builder-menu-mobile ast-builder-menu ast-builder-menu-mobile-focus-item ast-builder-layout-element site-header-focus-item"
        data-section="section-header-mobile-menu">
        <div class="ast-main-header-bar-alignment">
          <div class="main-header-bar-navigation">
            <nav class="site-navigation ast-flex-grow-1 navigation-accessibility site-header-focus-item"
              id="ast-mobile-site-navigation" aria-label="Site Navigation: Main Menu" itemscope="itemscope">
              <div class="main-navigation">
                <ul id="ast-hf-mobile-menu"
                  class="main-header-menu ast-nav-menu ast-flex  submenu-with-border astra-menu-animation-fade  stack-on-mobile">
                  <li
                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-7 current_page_item menu-item-21">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>/" aria-current="page" class="menu-link">Home</a>
                  </li>
                  <?php foreach($nav as $key => $item): ?>
                  <li class="menu-item menu-item-type-post_type menu-item-object-page">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item['url']); ?>.html" class="menu-link"><?php echo htmlentities($item['title']); ?></a>
                  </li>
                  <?php endforeach; ?>
                  <li class="change-lang">---------- CHANGE LANGUAGES -------</li>
                  <li class="lang-item" data-code="en" data-name="English" role="menuitem">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>javascript:translate.changeLanguage('english');">
                      <span class="flag-svg" aria-label="Arabic flag">
                        <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/en.svg">
                      </span>
                      <span class="name">English</span>
                    </a>
                  </li>

                  <!-- Arabic -->
                  <li class="lang-item" data-code="ar" data-name="Arabic" role="menuitem">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>javascript:translate.changeLanguage('arabic');">
                      <span class="flag-svg" aria-label="Arabic flag">
                        <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/ar.svg">
                      </span>
                      <span class="name">Arabic</span>
                    </a>
                  </li>

                  <!-- Dutch -->
                  <li class="lang-item" data-code="nl" data-name="Dutch" role="menuitem">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>javascript:translate.changeLanguage('dutch');">
                      <span class="flag-svg" aria-label="Dutch flag">
                        <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/nl.svg">
                      </span>
                      <span class="name">Dutch</span></a>
                  </li>

                  <!-- French -->
                  <li class="lang-item" data-code="fr" data-name="French" role="menuitem">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>javascript:translate.changeLanguage('french');">
                      <span class="flag-svg" aria-label="French flag">
                        <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/fr.svg">
                      </span>
                      <span class="name">French</span></a>
                  </li>

                  <!-- German -->
                  <li class="lang-item" data-code="de" data-name="German" role="menuitem">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>javascript:translate.changeLanguage('deutsch');">
                      <span class="flag-svg" aria-label="German flag">
                        <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/de.svg">
                      </span>
                      <span class="name">German</span></a>
                  </li>

                  <!-- Greek -->
                  <li class="lang-item" data-code="el" data-name="Greek" role="menuitem">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>javascript:translate.changeLanguage('greek');">
                      <span class="flag-svg" aria-label="Greek flag">
                        <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/el.svg">
                      </span>
                      <span class="name">Greek</span></a>
                  </li>

                  <!-- Hebrew -->
                  <li class="lang-item" data-code="he" data-name="Hebrew" role="menuitem">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>javascript:translate.changeLanguage('hebrew');">
                      <span class="flag-svg" aria-label="Hebrew flag">
                        <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/iw.svg">
                      </span>
                      <span class="name">Hebrew</span></a>
                  </li>

                  <li class="lang-item" data-code="hi" data-name="Hindi" role="menuitem">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>javascript:translate.changeLanguage('hindi');">
                      <span class="flag-svg" aria-label="Hebrew flag">
                        <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/hi.svg">
                      </span>
                      <span class="name">Hindi</span></a>
                  </li>

                  <li class="lang-item" data-code="it" data-name="Italian" role="menuitem">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>javascript:translate.changeLanguage('italian');">
                      <span class="flag-svg" aria-label="Hebrew flag">
                        <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/it.svg">
                      </span>
                      <span class="name">Italian</span></a>
                  </li>
                  <li class="lang-item" data-code="ja" data-name="Japanese" role="menuitem">
                    <a href="<?php echo htmlentities($syscon['basehost']); ?>javascript:translate.changeLanguage('japanese');">
                      <span class="flag-svg" aria-label="Hebrew flag">
                        <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/ja.svg">
                      </span>
                      <span class="name">Japanese</span></a>
                  </li>
                </ul>
              </div>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </div>
</header><!-- #masthead -->

    <div id="content" class="site-content">
      <div class="ast-container">
        <div id="primary" class="content-area primary">
          <main id="main" class="site-main">
            <article class="post-11 page type-page status-publish ast-article-single" id="post-11"
              itemscope="itemscope">
              <header class="entry-header ast-no-title ast-header-without-markup">
              </header> <!-- .entry-header -->
              <div class="entry-content clear" itemprop="text">
                <div data-elementor-type="wp-page" data-elementor-id="11" class="elementor elementor-11">
                  <div class="elementor-element elementor-element-122e55f e-flex e-con-boxed e-con e-parent"
                    data-id="122e55f" data-element_type="container"
                    data-settings="{&quot;background_background&quot;:&quot;classic&quot;}" style="background-image: url(<?php echo htmlentities($pic['banner']); ?>);">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-d4f38d4 e-con-full e-flex e-con e-child"
                        data-id="d4f38d4" data-element_type="container">
                        <div
                          class="elementor-element elementor-element-63d7f54 elementor-widget elementor-widget-heading"
                          data-id="63d7f54" data-element_type="widget" data-widget_type="heading.default">
                          <div class="elementor-widget-container">
                            <h1 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($arctype['title']); ?></h1>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-5042c3a e-flex e-con-boxed e-con e-parent"
                    data-id="5042c3a" data-element_type="container"
                    data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-eeba45c e-con-full e-flex e-con e-child"
                        data-id="eeba45c" data-element_type="container">
                        <div class="elementor-element elementor-element-76f51b9 e-con-full e-flex e-con e-child"
                          data-id="76f51b9" data-element_type="container">
                          <div class="elementor-element elementor-element-152a051 e-con-full e-flex e-con e-child"
                            data-id="152a051" data-element_type="container">
                            <div
                              class="elementor-element elementor-element-627be20 elementor-widget elementor-widget-heading"
                              data-id="627be20" data-element_type="widget" data-widget_type="heading.default">
                              <div class="elementor-widget-container">
                                <h3 class="elementor-heading-title elementor-size-default">
                                  <?php echo htmlentities($arctype['nickname']); ?></h3>
                              </div>
                            </div>
                            <div
                              class="elementor-element elementor-element-37f5908 elementor-widget elementor-widget-heading"
                              data-id="37f5908" data-element_type="widget" data-widget_type="heading.default">
                              <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default">
                                  <?php echo htmlentities($arctype['desc']); ?></h2>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div style="display:flex;justify-content:center;align-items:center;padding-top:20px;">
                            <?php foreach($nav as $key => $item): if($topid == $item['id']): foreach($item['son'] as $k => $v): ?>
                            <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($v['url']); ?>.html" style="color:#333;padding:0 10px;line-height:40px;font-size:18px;font-weight:600;" onmouseover="this.style.color='#ffc03d'" onmouseout="this.style.color='#333'"><?php echo htmlentities($v['title']); ?></a>
                            <?php endforeach; ?>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <!-- 行开始 -->
                        <div class="elementor-element elementor-element-c605f92 e-con-full e-flex e-con e-child"
                          data-id="c605f92" data-element_type="container">
                          <?php foreach($data as $key => $item): if($key < 3): ?> <div
                            class="elementor-element elementor-element-8d1658f e-con-full e-flex e-con e-child"
                            data-id="8d1658f" data-element_type="container">
                            <div
                              class="elementor-element elementor-element-09c03a8 elementor-position-top elementor-widget elementor-widget-image-box"
                              data-id="09c03a8" data-element_type="widget" data-widget_type="image-box.default">
                              <div class="elementor-widget-container">
                                <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html">
                                  <div class="elementor-image-box-wrapper">
                                    <figure class="elementor-image-box-img"><img fetchpriority="high" decoding="async"
                                        width="380" height="250"
                                        src="<?php echo htmlentities($syscon['basehost']); if($item['litpic'] != null): ?><?php echo htmlentities($item['litpic']); else: ?><?php echo htmlentities($pic['litpic']); ?><?php endif; ?>"
                                        class="attachment-full size-full wp-image-88" alt="<?php echo htmlentities($item['title']); ?>"
                                        sizes="(max-width: 380px) 100vw, 380px">
                                    </figure>
                                    <div class="elementor-image-box-content">
                                      <h3 class="elementor-image-box-title"><?php echo htmlentities($item['title']); ?></h3>
                                      <p class="elementor-image-box-description"
                                        style="color: #333;white-space: pre-line;">
                                        <?php echo htmlentities(mb_substr($item['desc'],0,50,'utf-8')); ?>...</p>
                                    </div>
                                  </div>
                                </a>
                              </div>
                            </div>
                            <div
                              class="elementor-element elementor-element-3484156 elementor-align-left elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                              data-id="3484156" data-element_type="widget" data-widget_type="icon-list.default">
                              <div class="elementor-widget-container">
                                <ul class="elementor-icon-list-items">
                                  <li class="elementor-icon-list-item">
                                    <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html">
                                      <span class="elementor-icon-list-icon">
                                        <i aria-hidden="true" class="fas fa-long-arrow-alt-right"></i>
                                      </span>
                                      <span class="elementor-icon-list-text">Read
                                        More</span>
                                    </a>
                                  </li>
                                  <li><?php echo htmlentities($item['keywords']); ?></li>
                                </ul>
                              </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php endforeach; ?>
                      </div>
                      <!-- 行结束 -->
                      <!-- 行开始 -->
                      <div class="elementor-element elementor-element-c605f92 e-con-full e-flex e-con e-child"
                        data-id="c605f92" data-element_type="container">
                        <?php foreach($data as $key => $item): if($key > 2 && $key < 6): ?> <div
                          class="elementor-element elementor-element-8d1658f e-con-full e-flex e-con e-child"
                          data-id="8d1658f" data-element_type="container">
                          <div
                            class="elementor-element elementor-element-09c03a8 elementor-position-top elementor-widget elementor-widget-image-box"
                            data-id="09c03a8" data-element_type="widget" data-widget_type="image-box.default">
                            <div class="elementor-widget-container">
                              <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html">
                                <div class="elementor-image-box-wrapper">
                                  <figure class="elementor-image-box-img"><img fetchpriority="high" decoding="async"
                                      width="380" height="250"
                                      src="<?php echo htmlentities($syscon['basehost']); if($item['litpic'] != null): ?><?php echo htmlentities($item['litpic']); else: ?><?php echo htmlentities($pic['litpic']); ?><?php endif; ?>"
                                      class="attachment-full size-full wp-image-88" alt="<?php echo htmlentities($item['title']); ?>"
                                      sizes="(max-width: 380px) 100vw, 380px">
                                  </figure>
                                  <div class="elementor-image-box-content">
                                    <h3 class="elementor-image-box-title"><?php echo htmlentities($item['title']); ?></h3>
                                    <p class="elementor-image-box-description"
                                      style="color: #333;white-space: pre-line;">
                                      <?php echo htmlentities(mb_substr($item['desc'],0,50,'utf-8')); ?>...</p>
                                  </div>
                                </div>
                              </a>
                            </div>
                          </div>
                          <div
                            class="elementor-element elementor-element-3484156 elementor-align-left elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                            data-id="3484156" data-element_type="widget" data-widget_type="icon-list.default">
                            <div class="elementor-widget-container">
                              <ul class="elementor-icon-list-items">
                                <li class="elementor-icon-list-item">
                                  <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html">
                                    <span class="elementor-icon-list-icon">
                                      <i aria-hidden="true" class="fas fa-long-arrow-alt-right"></i>
                                    </span>
                                    <span class="elementor-icon-list-text">Read
                                      More</span>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>
                      </div>
                      <?php endif; ?>
                      <?php endforeach; ?>
                    </div>
                    <!-- 行结束 -->
                    <!-- 行开始 -->
                    <div class="elementor-element elementor-element-c605f92 e-con-full e-flex e-con e-child"
                      data-id="c605f92" data-element_type="container">
                      <?php foreach($data as $key => $item): if($key > 5 && $key < 9): ?> <div
                        class="elementor-element elementor-element-8d1658f e-con-full e-flex e-con e-child"
                        data-id="8d1658f" data-element_type="container">
                        <div
                          class="elementor-element elementor-element-09c03a8 elementor-position-top elementor-widget elementor-widget-image-box"
                          data-id="09c03a8" data-element_type="widget" data-widget_type="image-box.default">
                          <div class="elementor-widget-container">
                            <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html"></a>
                            <div class="elementor-image-box-wrapper">

                              <figure class="elementor-image-box-img"><img fetchpriority="high" decoding="async"
                                  width="380" height="250"
                                  src="<?php echo htmlentities($syscon['basehost']); if($item['litpic'] != null): ?><?php echo htmlentities($item['litpic']); else: ?><?php echo htmlentities($pic['litpic']); ?><?php endif; ?>"
                                  class="attachment-full size-full wp-image-88" alt="<?php echo htmlentities($item['title']); ?>"
                                  sizes="(max-width: 380px) 100vw, 380px">
                              </figure>

                              <div class="elementor-image-box-content">
                                <h3 class="elementor-image-box-title"><?php echo htmlentities($item['title']); ?></h3>
                                <p class="elementor-image-box-description" style="color: #333;white-space: pre-line;">
                                  <?php echo htmlentities(mb_substr($item['desc'],0,50,'utf-8')); ?>...</p>
                              </div>
                            </div>
                            </a>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-3484156 elementor-align-left elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                          data-id="3484156" data-element_type="widget" data-widget_type="icon-list.default">
                          <div class="elementor-widget-container">
                            <ul class="elementor-icon-list-items">
                              <li class="elementor-icon-list-item">
                                <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html">
                                  <span class="elementor-icon-list-icon">
                                    <i aria-hidden="true" class="fas fa-long-arrow-alt-right"></i>
                                  </span>
                                  <span class="elementor-icon-list-text">Read
                                    More</span>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                  </div>
                  <!-- 行结束 -->
                  <div class="pglist">
  <?php echo $data; ?>
</div>
                </div>
              </div>
        </div>
      </div>
    </div><!-- .entry-content .clear -->
    </article><!-- #post-## -->
    </main><!-- #main -->
  </div><!-- #primary -->
  </div> <!-- ast-container -->
  </div><!-- #content -->
  <footer class="site-footer" id="colophon" itemscope="itemscope" itemid="#colophon">
  <div
    class="site-primary-footer-wrap ast-builder-grid-row-container site-footer-focus-item ast-builder-grid-row-4-equal ast-builder-grid-row-tablet-2-equal ast-builder-grid-row-mobile-full ast-footer-row-stack ast-footer-row-tablet-stack ast-footer-row-mobile-stack"
    data-section="section-primary-footer-builder">
    <div class="ast-builder-grid-row-container-inner">
      <div class="ast-builder-footer-grid-columns site-primary-footer-inner-wrap ast-builder-grid-row">
        <div class="site-footer-primary-section-1 site-footer-section site-footer-section-1">
          <aside class="footer-widget-area widget-area site-footer-focus-item footer-widget-area-inner"
            data-section="sidebar-widgets-footer-widget-1" aria-label="Footer Widget 1" role="region">
            <section id="block-8" class="widget widget_block">
              <h5
                class="wp-block-heading has-text-align-center has-white-color has-text-color has-link-color wp-elements-5dea66005abc60c299b497e4785ace3b">
                <?php echo htmlentities($syscon['f11']); ?></h5>
            </section>
            <section id="block-10" class="widget widget_block widget_text">
              <p class="has-white-color has-text-color has-link-color wp-elements-ae9cb5981b86ab2d6f2026ee75ba3909">
                <?php echo htmlentities($syscon['f12']); ?></p>
            </section>
            <section id="block-11" class="widget widget_block widget_text">
              <p class="has-white-color has-text-color has-link-color wp-elements-81de09b2c93733dfd037a7b6a1a8ff5b">
                <?php echo htmlentities($syscon['f13']); ?><br><?php echo htmlentities($syscon['f14']); ?></p>
            </section>
          </aside>
        </div>
        <div class="site-footer-primary-section-2 site-footer-section site-footer-section-2">
          <aside class="footer-widget-area widget-area site-footer-focus-item footer-widget-area-inner"
            data-section="sidebar-widgets-footer-widget-2" aria-label="Footer Widget 2" role="region">
            <section id="block-12" class="widget widget_block">
              <h5
                class="wp-block-heading has-white-color has-text-color has-link-color wp-elements-707df5db058952a2b6143da82f4add8b">
                <?php echo htmlentities($syscon['f21']); ?></h5>
            </section>
            <section id="nav_menu-3" class="widget widget_nav_menu">
              <nav class="menu-our-services-container" aria-label="Menu">
                <ul id="menu-our-services" class="menu">
                  <?php foreach($links as $key => $item): ?>
                  <li id="menu-item-375" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-375">
                    <a href="<?php echo htmlentities($item['linkurl']); ?>" target="_blank" class="menu-link"><?php echo htmlentities($item['title']); ?></a>
                  </li>
                  <?php endforeach; ?>
                </ul>
              </nav>
            </section>
          </aside>
        </div>
        <div class="site-footer-primary-section-3 site-footer-section site-footer-section-3">
          <aside class="footer-widget-area widget-area site-footer-focus-item footer-widget-area-inner"
            data-section="sidebar-widgets-footer-widget-3" aria-label="Footer Widget 3" role="region">
            <section id="block-15" class="widget widget_block">
              <h5
                class="wp-block-heading has-white-color has-text-color has-link-color wp-elements-fc5e60718e1872a86122c924e769c1e6">
                <?php echo htmlentities($syscon['f31']); ?></h5>
            </section>
            <section id="block-28" class="widget widget_block widget_text">
              <p class="has-white-color has-text-color has-link-color wp-elements-85287a83e94c1a43af609db7b542c6dc">
                <?php echo htmlentities($syscon['gsmc']); ?><br><?php echo htmlentities($syscon['address']); ?></p>
            </section>
            <!-- <section id="block-29" class="widget widget_block">
              <ul
                class="wp-block-list has-white-color has-text-color has-link-color wp-elements-3c8e0c7bdadb2bec490c796e2f048b4e">
                <li>(123) 1234-567-8901</li>



                <li>(123) 1234-567-8902<br><a href="javascript:;" class="__cf_email__"
                    data-cfemail="5f303939363c3a1f3a273e322f333a713c3032">[email&#160;protected]</a><br><a
                    href="javascript:;" class="__cf_email__"
                    data-cfemail="a3c0cccdd7c2c0d7e3c6dbc2ced3cfc68dc0ccce">[email&#160;protected]</a>
                </li>
              </ul>
            </section> -->
          </aside>
        </div>
        <div class="site-footer-primary-section-4 site-footer-section site-footer-section-4">
          <aside class="footer-widget-area widget-area site-footer-focus-item footer-widget-area-inner"
            data-section="sidebar-widgets-footer-widget-4" aria-label="Footer Widget 4" role="region">
            <section id="block-30" class="widget widget_block">
              <h5
                class="wp-block-heading has-white-color has-text-color has-link-color wp-elements-efa4928054402e7a426d6db89b27a41f">
                <?php echo htmlentities($syscon['f41']); ?></h5>
            </section>
            <section id="block-32" class="widget widget_block widget_text">
              <p class="has-white-color has-text-color has-link-color wp-elements-2cbbc8a933eff32dc862cd26fd0d324d">
                <?php echo htmlentities($syscon['tell']); ?><br><?php echo htmlentities($syscon['zj']); ?><br><?php echo htmlentities($syscon['email']); ?><br></p>
            </section>
          </aside>
        </div>
      </div>
    </div>

  </div>
  <div
    class="site-below-footer-wrap ast-builder-grid-row-container site-footer-focus-item ast-builder-grid-row-2-equal ast-builder-grid-row-tablet-2-equal ast-builder-grid-row-mobile-full ast-footer-row-stack ast-footer-row-tablet-stack ast-footer-row-mobile-stack"
    data-section="section-below-footer-builder">
    <div class="ast-builder-grid-row-container-inner">
      <div class="ast-builder-footer-grid-columns site-below-footer-inner-wrap ast-builder-grid-row">
        <div class="site-footer-below-section-1 site-footer-section site-footer-section-1">
          <div class="ast-builder-layout-element ast-flex site-footer-focus-item ast-footer-copyright"
            data-section="section-footer-builder">
            <div class="ast-footer-copyright">
              <p><?php echo htmlentities($syscon['powerby']); ?></p>
            </div>
          </div>
        </div>
        <div class="site-footer-below-section-2 site-footer-section site-footer-section-2">
          <div class="ast-builder-layout-element ast-flex site-footer-focus-item"
            data-section="section-fb-social-icons-1">
            <div class="ast-footer-social-1-wrap ast-footer-social-wrap">
              <div
                class="footer-social-inner-wrap element-social-inner-wrap social-show-label-false ast-social-color-type-custom ast-social-stack-none ast-social-element-style-filled">
                <a href="<?php echo htmlentities($syscon['headurl1']); ?>" aria-label="Facebook" target="_blank" rel="noopener noreferrer"
                  style="--color: #557dbc; --background-color: transparent;"
                  class="ast-builder-social-element ast-inline-flex ast-facebook footer-social-item"><span
                    aria-hidden="true" class="ahfb-svg-iconset ast-inline-flex svg-baseline"><svg
                      xmlns='http://www.w3.org/2000/svg' viewbox='0 0 448 512'>
                      <path
                        d='M400 32H48A48 48 0 0 0 0 80v352a48 48 0 0 0 48 48h137.25V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.27c-30.81 0-40.42 19.12-40.42 38.73V256h68.78l-11 71.69h-57.78V480H400a48 48 0 0 0 48-48V80a48 48 0 0 0-48-48z'>
                      </path>
                    </svg></span></a>
                <a href="<?php echo htmlentities($syscon['headurl2']); ?>" aria-label="Twitter" target="_blank" rel="noopener noreferrer"
                  style="--color: #7acdee; --background-color: transparent;"
                  class="ast-builder-social-element ast-inline-flex ast-twitter footer-social-item"><span
                    aria-hidden="true" class="ahfb-svg-iconset ast-inline-flex svg-baseline"><svg
                      xmlns='http://www.w3.org/2000/svg' viewbox='0 0 512 512'>
                      <path
                        d='M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z'>
                      </path>
                    </svg></span></a>
                <a href="<?php echo htmlentities($syscon['headurl3']); ?>" aria-label="Instagram" target="_blank" rel="noopener noreferrer"
                  style="--color: #8a3ab9; --background-color: transparent;"
                  class="ast-builder-social-element ast-inline-flex ast-instagram footer-social-item"><span
                    aria-hidden="true" class="ahfb-svg-iconset ast-inline-flex svg-baseline"><svg
                      xmlns='http://www.w3.org/2000/svg' viewbox='0 0 448 512'>
                      <path
                        d='M224,202.66A53.34,53.34,0,1,0,277.36,256,53.38,53.38,0,0,0,224,202.66Zm124.71-41a54,54,0,0,0-30.41-30.41c-21-8.29-71-6.43-94.3-6.43s-73.25-1.93-94.31,6.43a54,54,0,0,0-30.41,30.41c-8.28,21-6.43,71.05-6.43,94.33S91,329.26,99.32,350.33a54,54,0,0,0,30.41,30.41c21,8.29,71,6.43,94.31,6.43s73.24,1.93,94.3-6.43a54,54,0,0,0,30.41-30.41c8.35-21,6.43-71.05,6.43-94.33S357.1,182.74,348.75,161.67ZM224,338a82,82,0,1,1,82-82A81.9,81.9,0,0,1,224,338Zm85.38-148.3a19.14,19.14,0,1,1,19.13-19.14A19.1,19.1,0,0,1,309.42,189.74ZM400,32H48A48,48,0,0,0,0,80V432a48,48,0,0,0,48,48H400a48,48,0,0,0,48-48V80A48,48,0,0,0,400,32ZM382.88,322c-1.29,25.63-7.14,48.34-25.85,67s-41.4,24.63-67,25.85c-26.41,1.49-105.59,1.49-132,0-25.63-1.29-48.26-7.15-67-25.85s-24.63-41.42-25.85-67c-1.49-26.42-1.49-105.61,0-132,1.29-25.63,7.07-48.34,25.85-67s41.47-24.56,67-25.78c26.41-1.49,105.59-1.49,132,0,25.63,1.29,48.33,7.15,67,25.85s24.63,41.42,25.85,67.05C384.37,216.44,384.37,295.56,382.88,322Z'>
                      </path>
                    </svg></span></a>
                <a href="<?php echo htmlentities($syscon['headurl4']); ?>" aria-label="Linkedin" target="_blank" rel="noopener noreferrer"
                  style="--color: #1c86c6; --background-color: transparent;"
                  class="ast-builder-social-element ast-inline-flex ast-linkedin footer-social-item"><span
                    aria-hidden="true" class="ahfb-svg-iconset ast-inline-flex svg-baseline"><svg
                      xmlns='http://www.w3.org/2000/svg' viewbox='0 0 448 512'>
                      <path
                        d='M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z'>
                      </path>
                    </svg></span></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</footer><!-- #colophon -->
<script src="<?php echo htmlentities($syscon['basehost']); ?>/wp-content/plugins/elementor/assets/lib/font-awesome/js/v4-shims.min.js"
  id="font-awesome-4-shim-js"></script>
<script src="<?php echo htmlentities($syscon['basehost']); ?>/wp-includes/js/jquery/jquery.min.js" id="jquery-core-js"></script>
<script src="<?php echo htmlentities($syscon['basehost']); ?>/wp-includes/js/jquery/jquery-migrate.min.js" id="jquery-migrate-js"></script>
<script src="<?php echo htmlentities($syscon['basehost']); ?>/wp-includes/js/dist/dom-ready.min.js" id="wp-dom-ready-js"></script>
<script src="<?php echo htmlentities($syscon['basehost']); ?>/wp-includes/js/dist/vendor/wp-polyfill.min.js" id="wp-polyfill-js"></script>
<script src="<?php echo htmlentities($syscon['basehost']); ?>/wp-includes/js/dist/url.min.js" id="wp-url-js"></script>
<!-- 表单样式 -->
<link rel='stylesheet' id='wpforms-classic-base-css'
  href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/plugins/wpforms-lite/assets/css/frontend/classic/wpforms-base.min.css' media='all'>
<!-- 手机导航引入 -->
<script id="astra-theme-js-js-extra">
  var astra = { "break_point": "921", "isRtl": "", "is_scroll_to_id": "", "is_scroll_to_top": "", "is_header_footer_builder_active": "1", "responsive_cart_click": "flyout", "is_dark_palette": "" };
</script>
<script src="<?php echo htmlentities($syscon['basehost']); ?>/wp-content/themes/astra/assets/js/minified/frontend.min.js" id="astra-theme-js-js"></script>
<!-- 语言引入 -->
<script src="<?php echo htmlentities($syscon['basehost']); ?>/lang/lang.js"></script>
<script src="<?php echo htmlentities($syscon['basehost']); ?>/lang/translate.js"></script>
<script>
  // 只初始化一个翻译系统，避免冲突
  translate.language.setLocal('english');
  translate.service.use('client.edge');
  translate.language.setUrlParamControl();
  translate.listener.start();
</script>
<script>
  // 简易日志器
  const Logger = (moduleName) => ({
    info: (msg) => console.info(`[${moduleName}] ${msg}`),
    warn: (msg) => console.warn(`[${moduleName}] ${msg}`),
    error: (msg) => console.error(`[${moduleName}] ${msg}`)
  });

  const logger = Logger('LanguageSelector');

  // 语言元数据（包含对应的图标和translate.js的语言代码）
  const LANGUAGES = [
    {
      code: 'en',
      translateCode: 'english',
      name: 'English',
      flagHTML: `<span class="flag-emoji" aria-label="UK flag" style="font-size:16px;"> <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/en.svg"></span>`
    },
    {
      code: 'ar',
      translateCode: 'arabic',
      name: 'Arabic',
      flagHTML: `<span class="flag-svg" aria-label="Arabic flag"> <img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/ar.svg"></span>`
    },
    {
      code: 'nl',
      translateCode: 'dutch',
      name: 'Dutch',
      flagHTML: `<span class="flag-svg" aria-label="Dutch flag"><img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/nl.svg"></span>`
    },
    {
      code: 'fr',
      translateCode: 'french',
      name: 'French',
      flagHTML: `<span class="flag-svg" aria-label="French flag"><img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/fr.svg"></span>`
    },
    {
      code: 'de',
      translateCode: 'deutsch',
      name: 'German',
      flagHTML: `<span class="flag-svg" aria-label="German flag"><img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/de.svg"></span>`
    },
    {
      code: 'el',
      translateCode: 'greek',
      name: 'Greek',
      flagHTML: `<span class="flag-svg" aria-label="Greek flag"><img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/el.svg"></span>`
    },
    {
      code: 'he',
      translateCode: 'hebrew',
      name: 'Hebrew',
      flagHTML: `<span class="flag-svg" aria-label="Hebrew flag"><img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/iw.svg"></span>`
    },
    {
      code: 'hi',
      translateCode: 'hindi',
      name: 'Hindi',
      flagHTML: `<span class="flag-svg" aria-label="Hindi flag"><img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/hi.svg"></span>`
    },
    {
      code: 'it',
      translateCode: 'italian',
      name: 'Italian',
      flagHTML: `<span class="flag-svg" aria-label="Italian flag"><img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/it.svg"></span>`
    },
    {
      code: 'ja',
      translateCode: 'japanese',
      name: 'Japanese',
      flagHTML: `<span class="flag-svg" aria-label="Japanese flag"><img src="<?php echo htmlentities($syscon['basehost']); ?>/lang/images/ja.svg"></span>`
    }
  ];

  // 获取当前语言
  function getCurrentLanguage() {
    // 尝试从URL参数获取
    const urlParams = new URLSearchParams(window.location.search);
    const urlLang = urlParams.get('language');

    // 尝试从localStorage获取
    const storedLang = localStorage.getItem('preferred-language');

    // 默认语言
    return urlLang || storedLang || 'english';
  }

  // 获取对应的语言代码
  function getLanguageCode(translateCode) {
    const lang = LANGUAGES.find(l => l.translateCode === translateCode);
    return lang ? lang.code : 'en';
  }

  (function initLanguageSelector() {
    const trigger = document.getElementById('langTrigger');
    const menu = document.getElementById('langMenu');
    const langList = document.getElementById('langList');
    const currentCodeEl = document.getElementById('triggerCode');
    const demoText = document.getElementById('demoText');
    const triggerFlagEl = document.getElementById('triggerFlag');

    // 获取当前语言
    const currentTranslateCode = getCurrentLanguage();
    const currentCode = getLanguageCode(currentTranslateCode);
    const currentLang = LANGUAGES.find(l => l.code === currentCode) || LANGUAGES[0];

    function openMenu() {
      menu.classList.add('open');
      trigger.setAttribute('aria-expanded', 'true');
      logger.info('Opened language menu');
    }

    function closeMenu() {
      menu.classList.remove('open');
      trigger.setAttribute('aria-expanded', 'false');
      logger.info('Closed language menu');
    }

    function setCurrentLanguage(code) {
      const lang = LANGUAGES.find(l => l.code === code);
      if (!lang) return;

      // 更新UI
      triggerFlagEl.innerHTML = lang.flagHTML;
      currentCodeEl.textContent = code.toUpperCase();

      // 更新demo文本
      if (demoText) {
        demoText.textContent = `当前语言：${lang.name} (${code.toUpperCase()})。点击右上角的语言选择器切换语言。`;
      }

      logger.info(`Language set to ${code} (${lang.name})`);

      // 高亮当前选中项
      const items = langList.querySelectorAll('.lang-item');
      items.forEach(i => i.classList.remove('active'));
      const currentItem = Array.from(items).find(i => i.getAttribute('data-code') === code);
      if (currentItem) currentItem.classList.add('active');

      // 保存到localStorage
      localStorage.setItem('preferred-language', lang.translateCode);
    }

    // 打开/关闭菜单
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      if (menu.classList.contains('open')) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    // 点击菜单外部关闭
    document.addEventListener('click', (e) => {
      if (!menu.contains(e.target) && !trigger.contains(e.target)) {
        closeMenu();
      }
    });

    // 为每个语言项绑定事件
    const items = langList.querySelectorAll('.lang-item');
    items.forEach((item) => {
      item.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();

        const code = item.getAttribute('data-code');
        const lang = LANGUAGES.find(l => l.code === code);

        if (lang) {
          // 设置UI状态
          setCurrentLanguage(code);

          // 调用translate.js切换语言
          if (window.translate && typeof translate.changeLanguage === 'function') {
            translate.changeLanguage(lang.translateCode);
          }

          closeMenu();
        }
      });
    });

    // 监听translate.js的语言变化
    if (window.translate) {
      // 监听语言变化事件
      document.addEventListener('languageChanged', (e) => {
        if (e.detail && e.detail.language) {
          const code = getLanguageCode(e.detail.language);
          setCurrentLanguage(code);
        }
      });

      // 重写changeLanguage方法以便监听
      const originalChangeLanguage = translate.changeLanguage;
      translate.changeLanguage = function (language) {
        const result = originalChangeLanguage.call(this, language);

        // 触发自定义事件
        document.dispatchEvent(new CustomEvent('languageChanged', {
          detail: { language }
        }));

        return result;
      };
    }

    // 设置初始语言显示
    setCurrentLanguage(currentCode);

    // 初始执行翻译
    if (window.translate && typeof translate.execute === 'function') {
      translate.execute();
    }
  })();
</script>

  </div><!-- #page -->
</body>

</html>
