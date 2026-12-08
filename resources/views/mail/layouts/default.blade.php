<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="x-apple-disable-message-reformatting" />
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta name="color-scheme" content="light dark" />
  <meta name="supported-color-schemes" content="light dark" />
  <title>@yield('headline', config('app.name'))</title>
  <style type="text/css" rel="stylesheet" media="all">
    /* Base ------------------------------ */
    body {
      background-color: #F6C85A;
      color: #16130F;
      width: 100% !important;
      height: 100%;
      margin: 0;
      -webkit-text-size-adjust: none;
    }

    a {
      color: #5A0FD6;
    }

    a img {
      border: none;
    }

    td {
      word-break: break-word;
    }

    .preheader {
      display: none !important;
      visibility: hidden;
      mso-hide: all;
      font-size: 1px;
      line-height: 1px;
      max-height: 0;
      max-width: 0;
      opacity: 0;
      overflow: hidden;
    }

    /* Type ------------------------------ */

    body,
    td,
    th {
      font-family: ui-monospace, 'Cascadia Code', 'Source Code Pro', Menlo, Consolas, 'DejaVu Sans Mono', monospace;
    }

    td,
    th {
      font-size: 16px;
    }

    h1 {
      margin: 0 0 16px;
      font-size: 22px;
      line-height: 1.3;
      font-weight: bold;
      color: #16130F;
    }

    p,
    ul,
    ol,
    blockquote {
      margin: .4em 0 1.1875em;
      font-size: 16px;
      line-height: 1.625;
      color: #16130F;
    }

    .feed-url {
      display: inline;
      padding: 1px 5px;
      font-weight: bold;
      background-color: #FFF3C8;
      border: 1px solid #16130F;
      border-radius: 4px;
      word-break: break-all;
    }

    /* Buttons ------------------------------ */

    .button {
      display: inline-block;
      padding: 12px 22px;
      background-color: #6E12F5;
      border: 2px solid #16130F;
      border-right-width: 4px;
      border-bottom-width: 4px;
      border-radius: 10px;
      color: #FFFFFF !important;
      font-weight: bold;
      text-decoration: none;
      -webkit-text-size-adjust: none;
      box-sizing: border-box;
    }

    @media only screen and (max-width: 500px) {
      .button {
        width: 100% !important;
        text-align: center !important;
      }
    }

    /* Layout ------------------------------ */

    .email-wrapper,
    .email-content,
    .email-body {
      width: 100%;
      margin: 0;
      padding: 0;
    }

    .email-masthead {
      padding: 28px 0 20px;
      text-align: center;
    }

    .email-masthead_name {
      font-size: 16px;
      font-weight: bold;
      color: #16130F !important;
      text-decoration: none;
    }

    .email-body_inner {
      width: 570px;
      margin: 0 auto;
      padding: 0;
    }

    .email-panel {
      background-color: #FFFDF5;
      border: 2px solid #16130F;
      border-right-width: 5px;
      border-bottom-width: 5px;
      border-radius: 10px;
    }

    .content-cell {
      padding: 32px 35px 20px;
    }

    .body-action {
      width: 100%;
      margin: 24px auto 28px;
      padding: 0;
      text-align: center;
    }

    .email-footer {
      padding: 20px 35px 40px;
      text-align: center;
    }

    .email-footer p {
      font-size: 13px;
      line-height: 1.6;
      color: #4A3F2A;
    }

    @media only screen and (max-width: 600px) {
      .email-body_inner {
        width: 100% !important;
      }

      .content-cell {
        padding: 24px 20px 12px !important;
      }

      .email-footer {
        padding: 16px 20px 32px !important;
      }
    }

    /* Dark Mode ------------------------------ */

    :root {
      color-scheme: light dark;
      supported-color-schemes: light dark;
    }

    @media (prefers-color-scheme: dark) {
      body,
      .email-wrapper {
        background-color: #191C20 !important;
        color: #E9E4D4 !important;
      }

      .email-panel {
        background-color: #23272D !important;
        border-color: #E9E4D4 !important;
      }

      h1,
      p,
      .email-masthead_name {
        color: #E9E4D4 !important;
      }

      .logo-light {
        display: none !important;
      }

      .logo-dark {
        display: block !important;
        max-height: none !important;
      }

      .email-footer p {
        color: #A9A392 !important;
      }

      a {
        color: #C2A2FF !important;
      }

      .feed-url {
        background-color: #191C20 !important;
        border-color: #E9E4D4 !important;
      }

      .button {
        background-color: #7B2BFF !important;
        border-color: #E9E4D4 !important;
        color: #FFFFFF !important;
      }
    }

    [data-ogsc] body,
    [data-ogsc] .email-wrapper {
      background-color: #191C20 !important;
      color: #E9E4D4 !important;
    }

    [data-ogsc] .email-panel {
      background-color: #23272D !important;
      border-color: #E9E4D4 !important;
    }

    [data-ogsc] h1,
    [data-ogsc] p,
    [data-ogsc] .email-masthead_name {
      color: #E9E4D4 !important;
    }

    [data-ogsc] .logo-light {
      display: none !important;
    }

    [data-ogsc] .logo-dark {
      display: block !important;
      max-height: none !important;
    }

    [data-ogsc] a {
      color: #C2A2FF !important;
    }
  </style>
  <!--[if mso]>
  <style type="text/css">
    .f-fallback  {
      font-family: Arial, sans-serif;
    }
  </style>
  <![endif]-->
</head>
<body>
@hasSection('preheader')
  <span class="preheader">@yield('preheader')</span>
@endif
<table class="email-wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation" bgcolor="#F6C85A">
  <tr>
    <td align="center">
      <table class="email-content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
          <td class="email-masthead" align="center">
            <a href="{{ url('/') }}" class="f-fallback email-masthead_name">
              <img class="logo-light" src="{{ url('img/logo.png') }}" width="120" height="52" alt="{{ config('app.name') }}" style="display: block; margin: 0 auto; border: 0;" />
              <!--[if !mso]><!-->
              <img class="logo-dark" src="{{ url('img/logo-dark.png') }}" width="120" height="52" alt="{{ config('app.name') }}" style="display: none; max-height: 0; overflow: hidden; margin: 0 auto; border: 0;" />
              <!--<![endif]-->
            </a>
          </td>
        </tr>
        <tr>
          <td class="email-body" width="570" cellpadding="0" cellspacing="0">
            <table class="email-body_inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
              <tr>
                <td class="email-panel" bgcolor="#FFFDF5">
                  <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                    <tr>
                      <td class="content-cell">
                        <div class="f-fallback">
                          @hasSection('headline')
                            <h1>@yield('headline')</h1>
                          @endif
                          @yield('content')
                        </div>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              @hasSection('footer')
                <tr>
                  <td class="email-footer">
                    <div class="f-fallback">
                      @yield('footer')
                    </div>
                  </td>
                </tr>
              @endif
            </table>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
