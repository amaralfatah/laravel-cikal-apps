<!doctype html>
<html>
<head>
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="Content-Type" content="text/plain; charset=UTF-8" />
    <title>{{ $title ?? 'Email' }} </title>
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <style media="all">

        :root {
            color-scheme: light dark;
            supported-color-schemes: light dark;
        }
        div{
            color: black;
        }
        body {
            background-color: #fff;
            color: #111;
        }

        @media (prefers-color-scheme: dark) {
            body {
                background-color: #fff;
                color: #111;
            }
        }
        /* ------------------------------------- GLOBAL RESETS ------------------------------------- */
        /*All the styling goes here*/
        .body-email {
            /* ------------------------------------- BODY & CONTAINER ------------------------------------- */
            /* Set a max-width, and make it display as block so it will automatically stretch to that width, but will also shrink down on a phone or something */
            /* This should also be a block element, so that it will fill 100% of the .container */
            /* ------------------------------------- HEADER, FOOTER, MAIN ------------------------------------- */
            /* ------------------------------------- TYPOGRAPHY ------------------------------------- */
            /* ------------------------------------- BUTTONS ------------------------------------- */
            /* ------------------------------------- OTHER STYLES THAT MIGHT BE USEFUL ------------------------------------- */
            /* ------------------------------------- RESPONSIVE AND MOBILE FRIENDLY STYLES ------------------------------------- */
            /* ------------------------------------- PRESERVE THESE STYLES IN THE HEAD ------------------------------------- */
        }

        .body-email .btn-email {
            padding:10px;
            text-align : center;
            width:100%;
            margin:auto;
        }

        .body-email .btn-email button{
            color: white;
            font-size: 20px;
            padding: 10px 50px ;
            background-color:green;
        }

        .body-email img {
            border: none;
            -ms-interpolation-mode: bicubic;
            max-width: 100%;
        }
        .body-email body {
            background-color: #f6f6f6;
            font-family: sans-serif;
            -webkit-font-smoothing: antialiased;
            font-size: 14px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            -ms-text-size-adjust: 100%;
            -webkit-text-size-adjust: 100%;
        }
        .body-email table {
            border-collapse: separate;
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
            width: 100%;
        }
        .body-email table td {
            font-family: sans-serif;
            font-size: 14px;
            vertical-align: top;
        }
        .body-email .body {
            background-color: #f6f6f6;
            width: 100%;
        }
        .body-email .container {
            display: block;
            margin: 0 auto !important;
            /* makes it centered */
            max-width: 580px;
            padding: 10px;
            width: 580px;
        }
        .body-email .content {
            box-sizing: border-box;
            display: block;
            margin: 0 auto;
            max-width: 580px;
            padding: 10px;
        }
        .main {
            margin: auto;
            margin-bottom: 10px;
            background: #fff;
            border-radius: 3px;
            width: 100%;
        }
        .main table {
            width: 100%;
        }
        .body-email .wrapper {
            box-sizing: border-box;
            padding: 20px;
        }
        .body-email .content-block {
            padding-bottom: 10px;
            padding-top: 10px;
        }
        .body-email .footer {
            clear: both;
            margin-top: 10px;
            text-align: center;
            width: 100%;
        }
        .body-email .footer td, .body-email .footer p, .body-email .footer span, .body-email .footer a {
            color: #999;
            font-size: 12px;
            text-align: center;
        }
        .body-email h1, .body-email h2, .body-email h3, .body-email h4 {
            font-family: sans-serif;
            color: #2a3772;
            font-weight: 400;
            line-height: 1.4;
        }
        .body-email h1 {
            font-size: 35px;
            font-weight: 300;
            text-align: center;
            text-transform: capitalize;
        }
        .body-email p, .body-email ul, .body-email ol {
            font-family: sans-serif;
            font-size: 14px;
            font-weight: normal;
            margin: 0;
            margin-bottom: 15px;
        }
        .body-email p li, .body-email ul li, .body-email ol li {
            list-style-position: inside;
            margin-left: 5px;
        }
        .body-email a {
            color: #3498db;
            text-decoration: underline;
        }
        .body-email .btn {
            box-sizing: border-box;
            width: 100%;
        }
        .body-email .btn > tbody > tr > td {
            padding-bottom: 15px;
        }
        .body-email .btn table {
            width: auto;
        }
        .body-email .btn table td {
            background-color: #fff;
            border-radius: 5px;
            text-align: center;
        }
        .body-email .btn a {
            background-color: #fff;
            border: solid 1px #fea431;
            border-radius: 5px;
            box-sizing: border-box;
            color: #3498db;
            cursor: pointer;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
            margin: 0;
            padding: 12px 25px;
            text-decoration: none;
            text-transform: capitalize;
        }
        .body-email .btn-primary table td {
            background-color: #fea431;
        }
        .body-email .btn-primary a {
            background-color: #fea431;
            border-color: #fea431;
            color: #fff;
        }
        .body-email .last {
            margin-bottom: 0;
        }
        .body-email .first {
            margin-top: 0;
        }
        .body-email .align-center {
            text-align: center;
        }
        .body-email .align-right {
            text-align: right;
        }
        .body-email .align-left {
            text-align: left;
        }
        .body-email .clear {
            clear: both;
        }
        .body-email .mt0 {
            margin-top: 0;
        }
        .body-email .mb0 {
            margin-bottom: 0;
        }
        .body-email .preheader {
            color: transparent;
            display: none;
            height: 0;
            max-height: 0;
            max-width: 0;
            opacity: 0;
            overflow: hidden;
            mso-hide: all;
            visibility: hidden;
            width: 0;
        }
        .body-email .powered-by a {
            text-decoration: none;
        }
        .body-email hr {
            border: 0;
            border-bottom: 1px solid #fea431;
            margin: 20px 0;
        }
        @media only screen and (max-width: 620px) {
            .body-email table[class=body] h1 {
                font-size: 28px !important;
                margin-bottom: 10px !important;
            }
            .body-email table[class=body] p, .body-email table[class=body] ul, .body-email table[class=body] ol, .body-email table[class=body] td, .body-email table[class=body] span, .body-email table[class=body] a {
                font-size: 11px !important;
            }
            .body-email table[class=body] .wrapper, .body-email table[class=body] .article {
                padding: 10px !important;
            }
            .body-email table[class=body] .content {
                padding: 0 !important;
            }
            .body-email table[class=body] .container {
                padding: 0 !important;
                width: 100% !important;
            }
            .body-email table[class=body] .main {
                border-left-width: 0 !important;
                border-radius: 0 !important;
                border-right-width: 0 !important;
            }
            .body-email table[class=body] .btn table {
                width: 100% !important;
            }
            .body-email table[class=body] .btn a {
                width: 100% !important;
            }
            .body-email table[class=body] .img-responsive {
                height: auto !important;
                max-width: 100% !important;
                width: auto !important;
            }
        }
        @media all {
            .body-email .ExternalClass {
                width: 100%;
            }
            .body-email .ExternalClass, .body-email .ExternalClass p, .body-email .ExternalClass span, .body-email .ExternalClass font, .body-email .ExternalClass td, .body-email .ExternalClass div {
                line-height: 100%;
            }
            .body-email .apple-link a {
                color: inherit !important;
                font-family: inherit !important;
                font-size: inherit !important;
                font-weight: inherit !important;
                line-height: inherit !important;
                text-decoration: none !important;
            }
            .body-email #MessageViewBody a {
                color: inherit;
                text-decoration: none;
                font-size: inherit;
                font-family: inherit;
                font-weight: inherit;
                line-height: inherit;
            }
            .body-email .btn-primary table td:hover {
                background-color: #34495e !important;
            }
            .body-email .btn-primary a:hover {
                background-color: #34495e !important;
                border-color: #34495e !important;
            }
        }
        .body-email .width-full {
            width: 100%;
        }
        .body-email .width-10px {
            width: 10px;
        }
        .body-email .width-100px {
            width: 100px;
        }
        .body-email .font-weight-bold {
            font-weight: bold;
        }

        td {
            padding-top: 5px;
            padding-bottom: 5px;
            padding-left: 2px;
            padding-right: 2px;
        }

    </style>
</head>
<body class="body-email">
{{--<span class="preheader">This is preheader text. Some clients will show this text as a preview.</span>--}}
<table style="width:99.9312%" role="presentation" border="0" cellpadding="0" cellspacing="0" class="body">
    <tr>
        <td class="container">
            <div class="content">
            @if(isset($header))
                <div style="display: flex;align-content: center;">
                    <div style="  filter: invert(0) !important; padding-left: 10px; padding-right: 10px;padding-top: 5px;padding-bottom: 5px;" style="background-color:#fff">
                        <img src="{{ asset('img/icons/default.png') }}" width="150px;" alt="Logo Bukuku Personal" style="padding-bottom:15px;background-color: transparent"/>
                        {{--        <img src="https://drive.google.com/uc?export=view&id=1QVEr4FQUgNani-9VVSDJYX9o7Oj-vbzc" width="180px" alt="Logo Bukuku Personal" />--}}
                    </div>
                    <div style="align-self:center;margin: 0px;margin: auto;width: 100%;border-bottom: 2px solid #ea5b25; color:#2a3772;">
                        {{ $header }}
                    </div>
                </div>

            @endif
            <!-- START CENTERED WHITE CONTAINER -->
                <table  role="presentation" class="main" style="transform: translate(10px, -6px);">

                    <!-- START MAIN CONTENT AREA -->
                    <tr>
                        <td class="wrapper">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        {{ $slot }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- END MAIN CONTENT AREA -->
                </table>
                <!-- END CENTERED WHITE CONTAINER -->

                <!-- START FOOTER -->
                <div class="footer" style="border-top: solid #ea5b25 2px;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                        @if(($system ?? false) == '1')
                            <tr>
                                <td class="content-block">
                                    This email send by the system <span class="apple-link">Cikal (powered by qlok)</span>, do not reply this email.
                                </td>
                            </tr>
                            @else
                            <tr>
                                <td class="content-block powered-by" style="color: black;text-align: center" align="center">
                                    Powered by qlok
                                </td>
                            </tr>
                        @endif

                    </table>
                </div>
                <!-- END FOOTER -->
            </div>
        </td>
    </tr>
</table>
</body>
</html>
