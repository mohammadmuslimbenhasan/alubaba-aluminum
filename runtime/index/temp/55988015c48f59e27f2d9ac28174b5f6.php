<?php /*a:4:{s:69:"D:\wwwroot\china.alubaba-aluminum.com\app\index\view\index\index.html";i:1768873138;s:69:"D:\wwwroot\china.alubaba-aluminum.com\app\index\view\common\head.html";i:1768873040;s:69:"D:\wwwroot\china.alubaba-aluminum.com\app\index\view\common\lang.html";i:1768873282;s:71:"D:\wwwroot\china.alubaba-aluminum.com\app\index\view\common\footer.html";i:1768874635;}*/ ?>
<!DOCTYPE html>
<html lang="en-US">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlentities($syscon['webname']); ?></title>
  <meta name="keywords" content="<?php echo htmlentities($syscon['keywords']); ?>" />
  <meta name="description" content="<?php echo htmlentities($syscon['description']); ?>" />
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/themes/astra/assets/css/minified/main.min.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/themes/astra/assets/css/minified/style.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/themes/astra/assets/css/minified/style-inline.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/plugins/elementor/assets/css/frontend.min.css'>
  <link rel='stylesheet' href='<?php echo htmlentities($syscon['basehost']); ?>/wp-content/themes/astra/assets/css/minified/frontend-inline.css'>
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
  class="home wp-singular page-template-default page page-id-7 wp-custom-logo wp-embed-responsive wp-theme-astra ehf-template-astra ehf-stylesheet-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.11.13 ast-single-post ast-replace-site-logo-transparent ast-inherit-site-logo-transparent ast-theme-transparent-header ast-hfb-header elementor-default elementor-kit-4 elementor-page elementor-page-7">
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
            <article class="post-7 page type-page status-publish ast-article-single" id="post-7" itemscope="itemscope">
              <header class="entry-header ast-no-title ast-header-without-markup">
              </header> <!-- .entry-header -->
              <div class="entry-content clear" itemprop="text">
                <div data-elementor-type="wp-page" data-elementor-id="7" class="elementor elementor-7">
                  <div class="elementor-element elementor-element-d4ffd3e e-flex e-con-boxed e-con e-parent"
                    data-id="d4ffd3e" data-element_type="container"
                    data-settings="{&quot;background_background&quot;:&quot;classic&quot;}"
                    style="background-image: url(<?php echo htmlentities($pic['indexbanner']); ?>);">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-ea27d59 e-con-full e-flex e-con e-child"
                        data-id="ea27d59" data-element_type="container">
                        <div
                          class="elementor-element elementor-element-d6211bd elementor-widget elementor-widget-heading"
                          data-id="d6211bd" data-element_type="widget" data-widget_type="heading.default">
                          <div class="elementor-widget-container">
                            <h3 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p11']); ?></h3>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-949f175 elementor-widget elementor-widget-heading"
                          data-id="949f175" data-element_type="widget" data-widget_type="heading.default">
                          <div class="elementor-widget-container">
                            <h1 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p12']); ?></h1>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-7eaab47 elementor-widget__width-initial elementor-widget elementor-widget-text-editor"
                          data-id="7eaab47" data-element_type="widget" data-widget_type="text-editor.default">
                          <div class="elementor-widget-container"><?php echo htmlentities($syscon['p13']); ?></div>
                        </div>
                        <div class="elementor-element elementor-element-62f6d51 e-con-full e-flex e-con e-child"
                          data-id="62f6d51" data-element_type="container">
                          <div class="elementor-element elementor-element-59f1388 e-con-full e-flex e-con e-child"
                            data-id="59f1388" data-element_type="container">
                            <div
                              class="elementor-element elementor-element-2bd3402 elementor-widget elementor-widget-button"
                              data-id="2bd3402" data-element_type="widget" data-widget_type="button.default">
                              <div class="elementor-widget-container">
                                <div class="elementor-button-wrapper">
                                  <a class="elementor-button elementor-button-link elementor-size-sm"
                                    href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($arctypes[2]['url']); ?>.html">
                                    <span class="elementor-button-content-wrapper">
                                      <span class="elementor-button-text">Our Services</span>
                                    </span>
                                  </a>
                                </div>
                              </div>
                            </div>
                            <div
                              class="elementor-element elementor-element-7114e20 elementor-widget__width-auto elementor-widget elementor-widget-button"
                              data-id="7114e20" data-element_type="widget" data-widget_type="button.default">
                              <div class="elementor-widget-container">
                                <div class="elementor-button-wrapper">
                                  <a class="elementor-button elementor-button-link elementor-size-sm"
                                    href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($arctypes[7]['url']); ?>.html">
                                    <span class="elementor-button-content-wrapper">
                                      <span class="elementor-button-text">Contact Us</span>
                                    </span>
                                  </a>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-d45c306 e-flex e-con-boxed e-con e-parent"
                    data-id="d45c306" data-element_type="container"
                    data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-b81be35 e-con-full e-flex e-con e-child"
                        data-id="b81be35" data-element_type="container"
                        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                        <div
                          class="elementor-element elementor-element-ce79d14 elementor-widget elementor-widget-heading"
                          data-id="ce79d14" data-element_type="widget" data-widget_type="heading.default">
                          <div class="elementor-widget-container">
                            <h4 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p21']); ?></h4>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-4700a06 elementor-widget elementor-widget-heading"
                          data-id="4700a06" data-element_type="widget" data-widget_type="heading.default">
                          <div class="elementor-widget-container">
                            <h2 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p22']); ?></h2>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-b28a1e7 elementor-widget elementor-widget-text-editor"
                          data-id="b28a1e7" data-element_type="widget" data-widget_type="text-editor.default">
                          <div class="elementor-widget-container">
                            <p><?php echo htmlentities($syscon['p23']); ?></p>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-b164ba8 elementor-widget elementor-widget-button"
                          data-id="b164ba8" data-element_type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm"
                                href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($arctypes[7]['url']); ?>.html">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-text">Work With Us</span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-5b546eb e-con-full e-flex e-con e-child"
                        data-id="5b546eb" data-element_type="container">
                        <div class="elementor-element elementor-element-af11148 e-con-full e-flex e-con e-child"
                          data-id="af11148" data-element_type="container">
                          <div class="elementor-element elementor-element-ff99d01 e-con-full e-flex e-con e-child"
                            data-id="ff99d01" data-element_type="container"
                            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                            <div
                              class="elementor-element elementor-element-234dcae elementor-widget elementor-widget-icon-box"
                              data-id="234dcae" data-element_type="widget" data-widget_type="icon-box.default">
                              <div class="elementor-widget-container">
                                <div class="elementor-icon-box-wrapper">
                                  <div class="elementor-icon-box-content">
                                    <h2 class="elementor-icon-box-title">
                                      <span><?php echo htmlentities($syscon['p31']); ?></span>
                                    </h2>
                                    <p class="elementor-icon-box-description"><?php echo htmlentities($syscon['p32']); ?></p>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="elementor-element elementor-element-728e9f5 e-con-full e-flex e-con e-child"
                            data-id="728e9f5" data-element_type="container"
                            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                            <div
                              class="elementor-element elementor-element-248d72e elementor-widget elementor-widget-icon-box"
                              data-id="248d72e" data-element_type="widget" data-widget_type="icon-box.default">
                              <div class="elementor-widget-container">
                                <div class="elementor-icon-box-wrapper">
                                  <div class="elementor-icon-box-content">
                                    <h2 class="elementor-icon-box-title">
                                      <span><?php echo htmlentities($syscon['p33']); ?></span>
                                    </h2>
                                    <p class="elementor-icon-box-description"><?php echo htmlentities($syscon['p34']); ?></p>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="elementor-element elementor-element-cb8f633 e-con-full e-flex e-con e-child"
                          data-id="cb8f633" data-element_type="container">
                          <div class="elementor-element elementor-element-b389b8b e-con-full e-flex e-con e-child"
                            data-id="b389b8b" data-element_type="container"
                            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                            <div
                              class="elementor-element elementor-element-39e8808 elementor-widget elementor-widget-icon-box"
                              data-id="39e8808" data-element_type="widget" data-widget_type="icon-box.default">
                              <div class="elementor-widget-container">
                                <div class="elementor-icon-box-wrapper">
                                  <div class="elementor-icon-box-content">
                                    <h2 class="elementor-icon-box-title">
                                      <span><?php echo htmlentities($syscon['p35']); ?></span>
                                    </h2>
                                    <p class="elementor-icon-box-description"><?php echo htmlentities($syscon['p36']); ?></p>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="elementor-element elementor-element-7b2195e e-con-full e-flex e-con e-child"
                            data-id="7b2195e" data-element_type="container"
                            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                            <div
                              class="elementor-element elementor-element-94ee8fa elementor-widget elementor-widget-icon-box"
                              data-id="94ee8fa" data-element_type="widget" data-widget_type="icon-box.default">
                              <div class="elementor-widget-container">
                                <div class="elementor-icon-box-wrapper">
                                  <div class="elementor-icon-box-content">
                                    <h2 class="elementor-icon-box-title">
                                      <span><?php echo htmlentities($syscon['p37']); ?></span>
                                    </h2>
                                    <p class="elementor-icon-box-description"><?php echo htmlentities($syscon['p38']); ?></p>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-164b421 e-flex e-con-boxed e-con e-parent"
                    data-id="164b421" data-element_type="container"
                    data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-1b327cb e-con-full e-flex e-con e-child"
                        data-id="1b327cb" data-element_type="container">
                        <div class="elementor-element elementor-element-7948dce e-con-full e-flex e-con e-child"
                          data-id="7948dce" data-element_type="container">
                          <div class="elementor-element elementor-element-f91e953 e-con-full e-flex e-con e-child"
                            data-id="f91e953" data-element_type="container">
                            <div
                              class="elementor-element elementor-element-11c2c92 elementor-widget elementor-widget-heading"
                              data-id="11c2c92" data-element_type="widget" data-widget_type="heading.default">
                              <div class="elementor-widget-container">
                                <h4 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p41']); ?></h4>
                              </div>
                            </div>
                            <div
                              class="elementor-element elementor-element-e0e8ea1 elementor-widget elementor-widget-heading"
                              data-id="e0e8ea1" data-element_type="widget" data-widget_type="heading.default">
                              <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p42']); ?></h2>
                              </div>
                            </div>
                          </div>
                          <div class="elementor-element elementor-element-166fe3c e-con-full e-flex e-con e-child"
                            data-id="166fe3c" data-element_type="container">
                            <div
                              class="elementor-element elementor-element-819fd2e elementor-align-right elementor-mobile-align-left elementor-widget elementor-widget-button"
                              data-id="819fd2e" data-element_type="widget" data-widget_type="button.default">
                              <div class="elementor-widget-container">
                                <div class="elementor-button-wrapper">
                                  <a class="elementor-button elementor-button-link elementor-size-sm"
                                    href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($arctypes[2]['url']); ?>.html">
                                    <span class="elementor-button-content-wrapper">
                                      <span class="elementor-button-icon">
                                        <i aria-hidden="true" class="fas fa-long-arrow-alt-right"></i>
                                      </span>
                                      <span class="elementor-button-text">View
                                        All</span>
                                    </span>
                                  </a>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="elementor-element elementor-element-d6d6973 e-con-full e-flex e-con e-child"
                          data-id="d6d6973" data-element_type="container">
                          <?php foreach($state as $key => $item): if($key < 3): ?> <div
                            class="elementor-element elementor-element-372a8c5 e-con-full e-flex e-con e-child"
                            data-id="372a8c5" data-element_type="container">
                            <div
                              class="elementor-element elementor-element-b43ee8a elementor-position-top elementor-widget elementor-widget-image-box"
                              data-id="b43ee8a" data-element_type="widget" data-widget_type="image-box.default">
                              <div class="elementor-widget-container">
                                <div class="elementor-image-box-wrapper">
                                  <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html">
                                    <figure class="elementor-image-box-img"><img fetchpriority="high" decoding="async"
                                        width="380" height="250"
                                        src="<?php echo htmlentities($syscon['basehost']); if($item['litpic'] != null): ?><?php echo htmlentities($item['litpic']); else: ?><?php echo htmlentities($pic['litpic']); ?><?php endif; ?>"
                                        class="attachment-full size-full wp-image-88" alt="<?php echo htmlentities($syscon['short']); ?>"
                                        sizes="(max-width: 380px) 100vw, 380px">
                                    </figure>
                                  </a>
                                  <div class="elementor-image-box-content">
                                    <h3 class="elementor-image-box-title"><a
                                        href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html"
                                        style="color: #000;"><?php echo htmlentities($item['title']); ?></a></h3>
                                    <p class="elementor-image-box-description"><?php echo htmlentities($syscon['p43']); ?><br><?php echo htmlentities($syscon['p44']); ?></p>
                                  </div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php endforeach; ?>
                      </div>
                      <div class="elementor-element elementor-element-847a90d e-con-full e-flex e-con e-child"
                        data-id="847a90d" data-element_type="container">
                        <?php foreach($state as $key => $item): if($key > 2 && $key < 6): ?> <div
                          class="elementor-element elementor-element-320e4a7 e-con-full e-flex e-con e-child"
                          data-id="320e4a7" data-element_type="container">
                          <div
                            class="elementor-element elementor-element-baa0f21 elementor-position-top elementor-widget elementor-widget-image-box"
                            data-id="baa0f21" data-element_type="widget" data-widget_type="image-box.default">
                            <div class="elementor-widget-container">
                              <div class="elementor-image-box-wrapper">
                                <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html">
                                  <figure class="elementor-image-box-img"><img loading="lazy" decoding="async"
                                      width="380" height="250"
                                      src="<?php echo htmlentities($syscon['basehost']); if($item['litpic'] != null): ?><?php echo htmlentities($item['litpic']); else: ?><?php echo htmlentities($pic['litpic']); ?><?php endif; ?>"
                                      class="attachment-full size-full wp-image-91" alt="<?php echo htmlentities($syscon['short']); ?>"
                                      sizes="(max-width: 380px) 100vw, 380px">
                                  </figure>
                                </a>
                                <div class="elementor-image-box-content">
                                  <h3 class="elementor-image-box-title"><a
                                      href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html"
                                      style="color: #000;"><?php echo htmlentities($item['title']); ?></a></h3>
                                  <p class="elementor-image-box-description"><?php echo htmlentities($syscon['p43']); ?><br><?php echo htmlentities($syscon['p44']); ?></p>
                                </div>
                              </div>
                            </div>
                          </div>
                      </div>
                      <?php endif; ?>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>
              </div>
              <!-- 产品下方 -->
              <div class="elementor-element elementor-element-01268f1 e-con-full e-flex e-con e-parent"
                data-id="01268f1" data-element_type="container">
                <div class="elementor-element elementor-element-e9f5c4a e-con-full e-flex e-con e-child"
                  data-id="e9f5c4a" data-element_type="container"
                  data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                  <div class="elementor-element elementor-element-79dd1f2 e-con-full e-flex e-con e-child"
                    data-id="79dd1f2" data-element_type="container">
                    <div class="elementor-element elementor-element-aa4f347 e-con-full e-flex e-con e-child"
                      data-id="aa4f347" data-element_type="container">
                      <div class="elementor-element elementor-element-fc984e5 elementor-widget elementor-widget-heading"
                        data-id="fc984e5" data-element_type="widget" data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                          <h4 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p51']); ?></h4>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-4df1ac3 elementor-widget elementor-widget-heading"
                        data-id="4df1ac3" data-element_type="widget" data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                          <h2 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p52']); ?></h2>
                        </div>
                      </div>
                      <div
                        class="elementor-element elementor-element-3b5a0d1 elementor-widget elementor-widget-text-editor"
                        data-id="3b5a0d1" data-element_type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container"><?php echo htmlentities($syscon['p53']); ?></div>
                      </div>
                      <div class="elementor-element elementor-element-f493cf0 elementor-widget elementor-widget-button"
                        data-id="f493cf0" data-element_type="widget" data-widget_type="button.default">
                        <div class="elementor-widget-container">
                          <div class="elementor-button-wrapper">
                            <a class="elementor-button elementor-button-link elementor-size-sm"
                              href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($arctypes[7]['url']); ?>.html">
                              <span class="elementor-button-content-wrapper">
                                <span class="elementor-button-text">Get In
                                  Touch</span>
                              </span>
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="elementor-element elementor-element-b42b0cf e-con-full e-flex e-con e-child"
                  data-id="b42b0cf" data-element_type="container"
                  data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                  <div class="elementor-element elementor-element-36ce1ee e-con-full e-flex e-con e-child"
                    data-id="36ce1ee" data-element_type="container">
                    <div class="elementor-element elementor-element-70629de e-con-full e-flex e-con e-child"
                      data-id="70629de" data-element_type="container">
                      <div class="elementor-element elementor-element-3bfa10f elementor-widget elementor-widget-heading"
                        data-id="3bfa10f" data-element_type="widget" data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                          <h3 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p54']); ?></h3>
                        </div>
                      </div>
                      <div
                        class="elementor-element elementor-element-97a9e3b elementor-widget elementor-widget-text-editor"
                        data-id="97a9e3b" data-element_type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container"><?php echo htmlentities($syscon['p55']); ?></div>
                      </div>
                      <div
                        class="elementor-element elementor-element-007db15 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                        data-id="007db15" data-element_type="widget" data-widget_type="icon-list.default">
                        <div class="elementor-widget-container">
                          <ul class="elementor-icon-list-items">
                            <li class="elementor-icon-list-item">
                              <span class="elementor-icon-list-icon">
                                <i aria-hidden="true" class="fas fa-recycle"></i> </span>
                              <span class="elementor-icon-list-text"><?php echo htmlentities($syscon['p56']); ?></span>
                            </li>
                            <li class="elementor-icon-list-item">
                              <span class="elementor-icon-list-icon">
                                <i aria-hidden="true" class="fas fa-clock"></i>
                              </span>
                              <span class="elementor-icon-list-text"><?php echo htmlentities($syscon['p57']); ?></span>
                            </li>
                            <li class="elementor-icon-list-item">
                              <span class="elementor-icon-list-icon">
                                <i aria-hidden="true" class="fas fa-desktop"></i> </span>
                              <span class="elementor-icon-list-text"><?php echo htmlentities($syscon['p58']); ?></span>
                            </li>
                            <li class="elementor-icon-list-item">
                              <span class="elementor-icon-list-icon">
                                <i aria-hidden="true" class="fas fa-pencil-ruler"></i> </span>
                              <span class="elementor-icon-list-text"><?php echo htmlentities($syscon['p59']); ?></span>
                            </li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- <div class="elementor-element elementor-element-b23578b e-flex e-con-boxed e-con e-parent"
                data-id="b23578b" data-element_type="container"
                data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                <div class="e-con-inner">
                  <div class="elementor-element elementor-element-096db6e e-con-full e-flex e-con e-child"
                    data-id="096db6e" data-element_type="container">
                    <div class="elementor-element elementor-element-8ae3646 elementor-widget elementor-widget-heading"
                      data-id="8ae3646" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h4 class="elementor-heading-title elementor-size-default">
                          Sustainability</h4>
                      </div>
                    </div>
                    <div class="elementor-element elementor-element-dd54f6b elementor-widget elementor-widget-heading"
                      data-id="dd54f6b" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h2 class="elementor-heading-title elementor-size-default">
                          Transform Communities Across the Globe</h2>
                      </div>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-cb84393 e-con-full e-flex e-con e-child"
                    data-id="cb84393" data-element_type="container">
                    <div
                      class="elementor-element elementor-element-eab451f elementor-widget elementor-widget-text-editor"
                      data-id="eab451f" data-element_type="widget" data-widget_type="text-editor.default">
                      <div class="elementor-widget-container">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Pellentesque in ipsum id orci porta dapibus. Vivamus magna
                        justo, lacinia eget consectetur sed, convallis at tellus. </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-6955d4d e-flex e-con-boxed e-con e-parent"
                data-id="6955d4d" data-element_type="container"
                data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                <div class="e-con-inner">
                  <div class="elementor-element elementor-element-73ce37a e-con-full e-flex e-con e-child"
                    data-id="73ce37a" data-element_type="container">
                    <div class="elementor-element elementor-element-c31875b e-con-full e-flex e-con e-child"
                      data-id="c31875b" data-element_type="container"
                      data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                      <div class="elementor-element elementor-element-b6b0fc0 e-con-full e-flex e-con e-child"
                        data-id="b6b0fc0" data-element_type="container">
                        <div
                          class="elementor-element elementor-element-3bc6009 elementor-widget elementor-widget-icon-box"
                          data-id="3bc6009" data-element_type="widget" data-widget_type="icon-box.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-icon-box-wrapper">
                              <div class="elementor-icon-box-content">
                                <h3 class="elementor-icon-box-title">
                                  <span>
                                    Canada </span>
                                </h3>
                                <p class="elementor-icon-box-description">
                                  4446 Noble Rd, Cortes Island </p>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-eede26c elementor-align-left elementor-widget elementor-widget-button"
                          data-id="eede26c" data-element_type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo htmlentities($syscon['basehost']); ?>#">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="fas fa-long-arrow-alt-right"></i>
                                  </span>
                                  <span class="elementor-button-text">Direction</span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-ff18958 e-con-full e-flex e-con e-child"
                        data-id="ff18958" data-element_type="container">
                        <div
                          class="elementor-element elementor-element-554a38f elementor-widget elementor-widget-icon-box"
                          data-id="554a38f" data-element_type="widget" data-widget_type="icon-box.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-icon-box-wrapper">
                              <div class="elementor-icon-box-content">
                                <h3 class="elementor-icon-box-title">
                                  <span>
                                    United States </span>
                                </h3>
                                <p class="elementor-icon-box-description">
                                  2367 Speers Road, Brampton </p>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-0d2cfb4 elementor-align-left elementor-widget elementor-widget-button"
                          data-id="0d2cfb4" data-element_type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo htmlentities($syscon['basehost']); ?>#">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="fas fa-long-arrow-alt-right"></i>
                                  </span>
                                  <span class="elementor-button-text">Direction</span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-c28f1a9 e-con-full e-flex e-con e-child"
                        data-id="c28f1a9" data-element_type="container">
                        <div
                          class="elementor-element elementor-element-20dba6c elementor-widget elementor-widget-icon-box"
                          data-id="20dba6c" data-element_type="widget" data-widget_type="icon-box.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-icon-box-wrapper">
                              <div class="elementor-icon-box-content">
                                <h3 class="elementor-icon-box-title">
                                  <span>
                                    Australia </span>
                                </h3>
                                <p class="elementor-icon-box-description">
                                  3851 49th Avenue,
                                  Kugluktuk </p>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-2027dd8 elementor-align-left elementor-widget elementor-widget-button"
                          data-id="2027dd8" data-element_type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo htmlentities($syscon['basehost']); ?>#">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="fas fa-long-arrow-alt-right"></i>
                                  </span>
                                  <span class="elementor-button-text">Direction</span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div
                      class="elementor-element elementor-element-d14cf69 elementor-align-center elementor-widget elementor-widget-button"
                      data-id="d14cf69" data-element_type="widget" data-widget_type="button.default">
                      <div class="elementor-widget-container">
                        <div class="elementor-button-wrapper">
                          <a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo htmlentities($syscon['basehost']); ?>#">
                            <span class="elementor-button-content-wrapper">
                              <span class="elementor-button-text">View Our
                                Offices</span>
                            </span>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div> -->
              <div class="elementor-element elementor-element-90def38 e-flex e-con-boxed e-con e-parent"
                data-id="90def38" data-element_type="container"
                data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                <div class="e-con-inner">
                  <div class="elementor-element elementor-element-fe66c88 e-con-full e-flex e-con e-child"
                    data-id="fe66c88" data-element_type="container">
                    <div class="elementor-element elementor-element-b4ededb elementor-widget elementor-widget-heading"
                      data-id="b4ededb" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h4 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p61']); ?></h4>
                      </div>
                    </div>
                    <div class="elementor-element elementor-element-7bca866 elementor-widget elementor-widget-heading"
                      data-id="7bca866" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h2 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p62']); ?></h2>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-c311d28 e-flex e-con-boxed e-con e-parent"
                data-id="c311d28" data-element_type="container"
                data-settings="{&quot;background_background&quot;:&quot;gradient&quot;}">
                <div class="e-con-inner">
                  <div class="elementor-element elementor-element-9109d39 e-con-full e-flex e-con e-child"
                    data-id="9109d39" data-element_type="container">
                    <div class="elementor-element elementor-element-80ac6da e-con-full e-flex e-con e-child"
                      data-id="80ac6da" data-element_type="container">
                      <?php foreach($art5 as $key => $item): ?>
                      <div class="elementor-element elementor-element-faf2b5d e-con-full e-flex e-con e-child"
                        data-id="faf2b5d" data-element_type="container"
                        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}"
                        style="background-image: url(<?php if($item['litpic'] != null): ?><?php echo htmlentities($item['litpic']); else: ?><?php echo htmlentities($pic['litpic']); ?><?php endif; ?>);">
                        <div
                          class="elementor-element elementor-element-900a2dd elementor-widget elementor-widget-icon-box"
                          data-id="900a2dd" data-element_type="widget" data-widget_type="icon-box.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-icon-box-wrapper">
                              <div class="elementor-icon-box-content">
                                <h3 class="elementor-icon-box-title">
                                  <a href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html">
                                    <span><?php echo htmlentities($item['title']); ?></span>
                                  </a>
                                </h3>
                                <p class="elementor-icon-box-description"><?php echo htmlentities($item['title']); ?></p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <?php endforeach; ?>
                    </div>
                    <div
                      class="elementor-element elementor-element-a89d7a5 elementor-align-center elementor-widget elementor-widget-button"
                      data-id="a89d7a5" data-element_type="widget" data-widget_type="button.default">
                      <div class="elementor-widget-container">
                        <div class="elementor-button-wrapper">
                          <a class="elementor-button elementor-button-link elementor-size-sm"
                            href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($arctypes[1]['url']); ?>.html">
                            <span class="elementor-button-content-wrapper">
                              <span class="elementor-button-text">About Us</span>
                            </span>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-2d96af2 e-flex e-con-boxed e-con e-parent"
                data-id="2d96af2" data-element_type="container"
                data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                <div class="e-con-inner">
                  <div class="elementor-element elementor-element-2c852fe e-con-full e-flex e-con e-child"
                    data-id="2c852fe" data-element_type="container">
                    <div class="elementor-element elementor-element-18c1f63 elementor-widget elementor-widget-heading"
                      data-id="18c1f63" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h4 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p63']); ?></h4>
                      </div>
                    </div>
                    <div class="elementor-element elementor-element-ead625b elementor-widget elementor-widget-heading"
                      data-id="ead625b" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h2 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p64']); ?></h2>
                      </div>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-100091c e-con-full e-flex e-con e-child"
                    data-id="100091c" data-element_type="container">
                    <div
                      class="elementor-element elementor-element-3e4d438 elementor-align-right elementor-mobile-align-left elementor-widget elementor-widget-button"
                      data-id="3e4d438" data-element_type="widget" data-widget_type="button.default">
                      <div class="elementor-widget-container">
                        <div class="elementor-button-wrapper">
                          <a class="elementor-button elementor-button-link elementor-size-sm"
                            href="<?php echo htmlentities($syscon['basehost']); ?><?php echo htmlentities($arctypes[5]['url']); ?>.html">
                            <span class="elementor-button-content-wrapper">
                              <span class="elementor-button-text">View
                                Projects</span>
                            </span>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-a602a15 e-con-full e-flex e-con e-parent"
                data-id="a602a15" data-element_type="container">
                <?php foreach($art3 as $key => $item): ?>
                <div class="elementor-element elementor-element-e872e62 e-con-full e-flex e-con e-child"
                  data-id="e872e62" data-element_type="container"
                  data-settings="{&quot;background_background&quot;:&quot;classic&quot;}"
                  style="background-image: url(<?php if($item['litpic'] != null): ?><?php echo htmlentities($item['litpic']); else: ?><?php echo htmlentities($pic['litpic']); ?><?php endif; ?>);">
                  <div
                    class="elementor-element elementor-element-c82c258 elementor-widget elementor-widget-hfe-infocard"
                    data-id="c82c258" data-element_type="widget" data-widget_type="hfe-infocard.default">
                    <div class="elementor-widget-container">
                      <div class="hfe-infocard">
                        <div class="hfe-infocard-title-wrap">
                          <h4 class="hfe-infocard-title elementor-inline-editing"
                            data-elementor-setting-key="infocard_title" data-elementor-inline-editing-toolbar="basic">
                            <?php echo htmlentities($item['title']); ?></h4>
                        </div>
                        <div class="hfe-infocard-text-wrap">
                          <div class="hfe-infocard-text elementor-inline-editing"
                            data-elementor-setting-key="infocard_description"
                            data-elementor-inline-editing-toolbar="advanced"><?php echo htmlentities(date('Y-m-d',!is_numeric($item['create_time'])? strtotime($item['create_time']) : $item['create_time'])); ?></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
              <div style="width: 100%;height: 13rem;"></div>
              <!-- 客户怎么说 -->
              <!-- <div class="elementor-element elementor-element-bb98507 e-flex e-con-boxed e-con e-parent"
                data-id="bb98507" data-element_type="container"
                data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                <div class="e-con-inner">
                  <div class="elementor-element elementor-element-a0b52e2 e-con-full e-flex e-con e-child"
                    data-id="a0b52e2" data-element_type="container">
                    <div class="elementor-element elementor-element-6d651ee elementor-widget elementor-widget-heading"
                      data-id="6d651ee" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h4 class="elementor-heading-title elementor-size-default">Whar
                          Our Clients Say</h4>
                      </div>
                    </div>
                    <div class="elementor-element elementor-element-f696ce7 elementor-widget elementor-widget-heading"
                      data-id="f696ce7" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h2 class="elementor-heading-title elementor-size-default">
                          Testimonials </h2>
                      </div>
                    </div>
                    <div class="elementor-element elementor-element-b881e64 e-con-full e-flex e-con e-child"
                      data-id="b881e64" data-element_type="container">
                      <div class="elementor-element elementor-element-b6f515f e-con-full e-flex e-con e-child"
                        data-id="b6f515f" data-element_type="container"
                        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                        <div class="elementor-element elementor-element-e3ad9fd elementor-widget elementor-widget-image"
                          data-id="e3ad9fd" data-element_type="widget" data-widget_type="image.default">
                          <div class="elementor-widget-container">
                            <img loading="lazy" decoding="async" width="70" height="70"
                              src="<?php echo htmlentities($syscon['basehost']); ?>/wp-content/uploads/sites/977/2021/11/h1-team-img-04-100x100-1.png"
                              class="attachment-large size-large wp-image-166" alt="<?php echo htmlentities($syscon['short']); ?>">
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-e1918d6 elementor-widget elementor-widget-heading"
                          data-id="e1918d6" data-element_type="widget" data-widget_type="heading.default">
                          <div class="elementor-widget-container">
                            <h4 class="elementor-heading-title elementor-size-default">
                              Engineering Manager</h4>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-c122418 elementor-vertical-align-top elementor-widget elementor-widget-image-box"
                          data-id="c122418" data-element_type="widget" data-widget_type="image-box.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-image-box-wrapper">
                              <div class="elementor-image-box-content">
                                <h3 class="elementor-image-box-title">Alice
                                  Howard</h3>
                                <p class="elementor-image-box-description">Lorem
                                  ipsum dolor sit amet, consectetur adipiscing
                                  elit. Ut elit tellus, luctus nec ullamcorper
                                  mattis, pulvinar dapibus leo.</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-58468af e-con-full e-flex e-con e-child"
                        data-id="58468af" data-element_type="container"
                        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                        <div class="elementor-element elementor-element-9df9e60 elementor-widget elementor-widget-image"
                          data-id="9df9e60" data-element_type="widget" data-widget_type="image.default">
                          <div class="elementor-widget-container">
                            <img loading="lazy" decoding="async" width="70" height="70"
                              src="<?php echo htmlentities($syscon['basehost']); ?>/wp-content/uploads/sites/977/2021/11/team-img-04-100x100-1.png"
                              class="attachment-large size-large wp-image-167" alt="<?php echo htmlentities($syscon['short']); ?>">
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-76b4c56 elementor-widget elementor-widget-heading"
                          data-id="76b4c56" data-element_type="widget" data-widget_type="heading.default">
                          <div class="elementor-widget-container">
                            <h4 class="elementor-heading-title elementor-size-default">
                              Interior Designer</h4>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-0c1851c elementor-vertical-align-top elementor-widget elementor-widget-image-box"
                          data-id="0c1851c" data-element_type="widget" data-widget_type="image-box.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-image-box-wrapper">
                              <div class="elementor-image-box-content">
                                <h3 class="elementor-image-box-title">Nathan
                                  Marshall</h3>
                                <p class="elementor-image-box-description">Lorem
                                  ipsum dolor sit amet, consectetur adipiscing
                                  elit. Ut elit tellus, luctus nec ullamcorper
                                  mattis, pulvinar dapibus leo.</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="elementor-element elementor-element-1b0010c e-con-full e-flex e-con e-child"
                      data-id="1b0010c" data-element_type="container">
                      <div class="elementor-element elementor-element-a87a177 e-con-full e-flex e-con e-child"
                        data-id="a87a177" data-element_type="container"
                        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                        <div class="elementor-element elementor-element-e7f972a elementor-widget elementor-widget-image"
                          data-id="e7f972a" data-element_type="widget" data-widget_type="image.default">
                          <div class="elementor-widget-container">
                            <img loading="lazy" decoding="async" width="70" height="70"
                              src="<?php echo htmlentities($syscon['basehost']); ?>/wp-content/uploads/sites/977/2021/11/h1-img-02-100x100-1.png"
                              class="attachment-large size-large wp-image-168" alt="<?php echo htmlentities($syscon['short']); ?>">
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-3c5496e elementor-widget elementor-widget-heading"
                          data-id="3c5496e" data-element_type="widget" data-widget_type="heading.default">
                          <div class="elementor-widget-container">
                            <h4 class="elementor-heading-title elementor-size-default">
                              Architect</h4>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-d9a8903 elementor-vertical-align-top elementor-widget elementor-widget-image-box"
                          data-id="d9a8903" data-element_type="widget" data-widget_type="image-box.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-image-box-wrapper">
                              <div class="elementor-image-box-content">
                                <h3 class="elementor-image-box-title">Ema Romero
                                </h3>
                                <p class="elementor-image-box-description">Lorem
                                  ipsum dolor sit amet, consectetur adipiscing
                                  elit. Ut elit tellus, luctus nec ullamcorper
                                  mattis, pulvinar dapibus leo.</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-a70c4c7 e-con-full e-flex e-con e-child"
                        data-id="a70c4c7" data-element_type="container"
                        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                        <div class="elementor-element elementor-element-f257bd1 elementor-widget elementor-widget-image"
                          data-id="f257bd1" data-element_type="widget" data-widget_type="image.default">
                          <div class="elementor-widget-container">
                            <img loading="lazy" decoding="async" width="70" height="70"
                              src="<?php echo htmlentities($syscon['basehost']); ?>/wp-content/uploads/sites/977/2021/11/h2-team-img-04.png"
                              class="attachment-large size-large wp-image-169" alt="<?php echo htmlentities($syscon['short']); ?>">
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-caf99b3 elementor-widget elementor-widget-heading"
                          data-id="caf99b3" data-element_type="widget" data-widget_type="heading.default">
                          <div class="elementor-widget-container">
                            <h4 class="elementor-heading-title elementor-size-default">
                              Manager</h4>
                          </div>
                        </div>
                        <div
                          class="elementor-element elementor-element-be28470 elementor-vertical-align-top elementor-widget elementor-widget-image-box"
                          data-id="be28470" data-element_type="widget" data-widget_type="image-box.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-image-box-wrapper">
                              <div class="elementor-image-box-content">
                                <h3 class="elementor-image-box-title">Ann Smith
                                </h3>
                                <p class="elementor-image-box-description">Lorem
                                  ipsum dolor sit amet, consectetur adipiscing
                                  elit. Ut elit tellus, luctus nec ullamcorper
                                  mattis, pulvinar dapibus leo.</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div> -->
              <div class="elementor-element elementor-element-431707a e-flex e-con-boxed e-con e-parent"
                data-id="431707a" data-element_type="container"
                data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                <div class="e-con-inner">
                  <div class="elementor-element elementor-element-7671b54 e-con-full e-flex e-con e-child"
                    data-id="7671b54" data-element_type="container"
                    data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="elementor-element elementor-element-2f3bd83 elementor-widget elementor-widget-heading"
                      data-id="2f3bd83" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h2 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p71']); ?></h2>
                      </div>
                    </div>
                    <div
                      class="elementor-element elementor-element-7cd7504 elementor-widget elementor-widget-text-editor"
                      data-id="7cd7504" data-element_type="widget" data-widget_type="text-editor.default">
                      <div class="elementor-widget-container"><?php echo htmlentities($syscon['p72']); ?></div>
                    </div>
                    <div class="elementor-element elementor-element-b60bcfc elementor-widget elementor-widget-wpforms"
                      data-id="b60bcfc" data-element_type="widget" data-widget_type="wpforms.default">
                      <div class="elementor-widget-container">
                        <div class="wpforms-container " id="wpforms-176">
                          <form id="wpforms-form-176" class="wpforms-validate wpforms-form wpforms-ajax-form"
                            data-formid="176" method="post" enctype="multipart/form-data" action="javascript:;"
                            data-token="2c5d6bb7b0832c5c843c534a0e1ce9e3" data-token-time="1767220959">
                            <div class="wpforms-field-container">
                              <div id="wpforms-176-field_0-container" class="wpforms-field wpforms-field-name"
                                data-field-id="0"><label class="wpforms-field-label wpforms-label-hide"
                                  for="wpforms-176-field_0">Name <span
                                    class="wpforms-required-label">*</span></label><input type="text"
                                  id="wpforms-176-field_0" class="wpforms-field-large wpforms-field-required"
                                  name="wpforms[fields][0]" placeholder="Enter your name" required>
                              </div>
                              <div id="wpforms-176-field_1-container" class="wpforms-field wpforms-field-email"
                                data-field-id="1"><label class="wpforms-field-label wpforms-label-hide"
                                  for="wpforms-176-field_1">Email <span
                                    class="wpforms-required-label">*</span></label><input type="email"
                                  id="wpforms-176-field_1" class="wpforms-field-large wpforms-field-required"
                                  name="wpforms[fields][1]" placeholder="Enter your email address" spellcheck="false"
                                  required></div>
                              <div id="wpforms-176-field_2-container" class="wpforms-field wpforms-field-textarea"
                                data-field-id="2"><label class="wpforms-field-label wpforms-label-hide"
                                  for="wpforms-176-field_2">Comment or Message
                                  <span class="wpforms-required-label">*</span></label><textarea
                                  id="wpforms-176-field_2" class="wpforms-field-medium wpforms-field-required"
                                  name="wpforms[fields][2]" placeholder="Message" required></textarea>
                              </div>
                            </div><!-- .wpforms-field-container -->
                            <div class="wpforms-submit-container">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo htmlentities($syscon['basehost']); ?>"
                                style="background-color: #ffc03d;">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-text">SEND MESSAGE</span>
                                </span>
                              </a>
                              <!-- <button type="submit" name="wpforms[submit]" id="wpforms-submit-1760"
                                class="wpforms-submit0" data-alt-text="Sending..." data-submit-text="SEND MESSAGE"
                                aria-live="assertive" value="wpforms-submit">SEND MESSAGE</button> -->
                              <img loading="lazy" decoding="async"
                                src="<?php echo htmlentities($syscon['basehost']); ?>/wp-content/plugins/wpforms-lite/assets/images/submit-spin.svg"
                                class="wpforms-submit-spinner" style="display: none;" width="26" height="26"
                                alt="Loading">
                            </div>
                          </form>
                          <script>
                            document.addEventListener('DOMContentLoaded', function () {
                              // 获取表单和按钮元素
                              const form = document.getElementById('wpforms-form-176');
                              const submitButton = form.querySelector('.elementor-button');
                              // 为按钮添加点击事件
                              submitButton.addEventListener('click', function (e) {
                                e.preventDefault(); // 防止A标签的默认行为
                                // 验证表单
                                if (!form.checkValidity()) {
                                  // 触发浏览器原生验证提示
                                  form.reportValidity();
                                  return;
                                }
                                // 收集表单数据
                                const formData = new FormData();
                                // 添加表单字段
                                formData.append('name', document.getElementById('wpforms-176-field_0').value);
                                formData.append('email', document.getElementById('wpforms-176-field_1').value);
                                formData.append('message', document.getElementById('wpforms-176-field_2').value);
                                // 添加WPForms需要的其他数据
                                // formData.append('action', 'wpforms_submit');
                                // formData.append('page_url', window.location.href);
                                // formData.append('page_title', document.title);
                                // 创建AJAX请求
                                fetch('/message', {
                                  method: 'POST',
                                  body: formData,
                                  headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                  }
                                })
                                  .then(response => response.json())
                                  .then(data => {
                                    console.log(data);
                                    if (data.code == 1) {
                                      alert('Send OK！');
                                      form.reset(); // 清空表单
                                    } else {
                                      alert('ERROR：' + (data.msg || 'ERROR'));
                                    }
                                  })
                                  .catch(error => {
                                    console.error('Error:', error);
                                    alert('ERROR');
                                  });
                              });
                            });
                          </script>
                        </div> <!-- .wpforms-container -->
                      </div>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-d118cc3 e-con-full e-flex e-con e-child"
                    data-id="d118cc3" data-element_type="container">
                    <div class="elementor-element elementor-element-e367a10 elementor-widget elementor-widget-heading"
                      data-id="e367a10" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h4 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p73']); ?></h4>
                      </div>
                    </div>
                    <div class="elementor-element elementor-element-e05ea9a elementor-widget elementor-widget-heading"
                      data-id="e05ea9a" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h2 class="elementor-heading-title elementor-size-default"><?php echo htmlentities($syscon['p74']); ?></h2>
                      </div>
                    </div>
                    <div class="elementor-element elementor-element-70cf52e elementor-widget elementor-widget-accordion"
                      data-id="70cf52e" data-element_type="widget" data-widget_type="accordion.default">
                      <div class="elementor-widget-container">
                        <div class="elementor-accordion">
                          <?php foreach($art10 as $key => $item): ?>
                          <div class="elementor-accordion-item">
                            <div id="elementor-tab-title-1181" class="elementor-tab-title" data-tab="1" role="button"
                              aria-controls="elementor-tab-content-1181" aria-expanded="false">
                              <span class="elementor-accordion-icon elementor-accordion-icon-right" aria-hidden="true">
                                <span class="elementor-accordion-icon-closed"><i class="fas fa-plus"></i></span>
                                <span class="elementor-accordion-icon-opened"><i class="fas fa-minus"></i></span>
                              </span>
                              <a class="elementor-accordion-title" tabindex="0"
                                href="<?php echo htmlentities($syscon['basehost']); ?>/<?php echo htmlentities($item->arctype['url']); ?>/<?php echo htmlentities($item['id']); ?>.html"><?php echo htmlentities($key+1); ?>.
                                <?php echo htmlentities($item['title']); ?></a>
                            </div>
                            <!-- <div id="elementor-tab-content-1181" class="elementor-tab-content elementor-clearfix"
                              data-tab="1" role="region" aria-labelledby="elementor-tab-title-1181">
                              <p>Lorem ipsum dolor sit amet, consectetur
                                adipiscing elit. Ut elit tellus, luctus nec
                                ullamcorper mattis, pulvinar dapibus leo.</p>
                            </div> -->
                          </div>
                          <?php endforeach; ?>
                        </div>
                      </div>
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

</html>
