<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet" />
    <title>How loyality works</title>
  </head>

  <style type="text/css">
    *,
    *::after,
    *::before {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      background-color: #fff;
      font-family: "Poppins", sans-serif;
    }

    .heading {
      font-size: 24px;
      font-weight: bold;
    }
    .btn {
      width: 100%;
      background-color: #ff8c00;
      color: #fff;
      border-radius: 8px;
      text-transform: uppercase;
      padding: 10px 20px;
      display: block;
      text-decoration: none;
      letter-spacing: 0.6px;
    }

    header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      border-radius: 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background-color: #fff;
      padding: 15px 25px 10px;
      border-bottom: 1px solid #ccc;
    }
    header .heading {
      font-size: 18px;
    }
    header span.close-icon {
      font-size: 34px;
    }

    .hero {
      background-image: url("{{ asset('images/webview/background-image.png') }}");
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      height: 300px;
      width: 100%;
    }
    .hero .overlay {
      background-color: rgba(0, 0, 0, 0.6);
    }
    .hero .overlay,
    .hero .overlay .heading-holder {
      width: 100%;
      height: 100%;
    }
    .hero .overlay .heading-holder {
      display: flex;
      align-items: flex-end;
      justify-content: center;
      text-align: center;
      padding: 20px 5% 40px 5%;
    }
    .hero .overlay .heading-holder .heading {
      color: #fff;
    }

    .how-works {
      padding: 10px 5% 10px 5%;
      margin: 30px 0 0px 0;
    }
    .how-works .heading-holder {
      text-align: center;
      margin-bottom: 10px;
      /* color: #FF8C00; */
    }
    .how-works .flex {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      column-gap: 5px;
      margin-bottom: 40px;
    }
    .how-works .flex .image-holder {
      width: 130px;
      height: auto;
      text-align: center;
    }
    .how-works .flex .image-holder img {
      width: 100%;
      margin: 0 auto;
      height: auto;
    }
    .how-works .flex .content {
      width: auto;
      height: auto;
      margin-left: 15px;
    }
    .how-works .flex .content h4 {
      font-size: 18px;
      margin-bottom: 10px;
    }
    .how-works .flex .content p {
      font-size:  16px;
      color: #ff8c00
    }

    .download-app {
      width: 90%;
      margin: 0 auto;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    .download-app .holder {
      text-align: center;
      padding: 30px 5%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      column-gap: 10px;
    }
    .download-app .holder h1 {
      font-size: 20px;
    }
    .faq-holder {
      margin-top: 80px;
    }
    .faq-holder .heading-holder {
      margin-bottom: 0px;
      text-align: center;
    }
    .faq-holder .accordions {
      width: 100%;
      padding: 10px 5% 0 5%;
    }
    .faq-holder .accordions .accordion {
      border-bottom: 1px solid #eee;
      padding: 20px 0;
      overflow: hidden;
    }
    .faq-holder .accordions .accordion .question {
      padding: 5px;
    }
    .faq-holder .accordions .accordion .question p {
      font-size: 16px;
      font-weight: 500;
    }
    .faq-holder .accordions .accordion .answer {
      height: 0;
      display: none;
      padding: 20px 10px 20px 5px;
    }
    .faq-holder .accordions .accordion .answer p {
      font-size: 15px;
      color: #666;
    }
    .faq-holder .accordions .accordion .answer.active {
      height: auto;
      display: block;
    }
    .faq-holder .read-more {
      padding: 10px;
      text-align: center;
      border-top: 1px solid #ccc;
      border-bottom: 1px solid #ccc;
    }

    .footer {
      background-color: #f9f9f9;
      padding: 40px 5%;
    }
    .footer .heading-holder {
      padding: 20px 0;
      text-align: center;
    }
    .footer .full-width {
      width: 100%;
    }
    .footer .flex {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      margin-bottom: 20px;
    }
    .footer .flex .inline {
      width: auto;
    }
    .footer .flex .inline.icon {
      width: 50px;
    }
    .footer .flex .inline.icon img {
      width: 30px;
      height: 30px;
    }
    .footer .flex .inline span {
      font-size: 13px;
      color: #333A4D;
    }
    .footer .flex .inline p {
      font-size: 18px;
      font-weight: 700;
    }
    footer {
      height: 300px;
      padding: 40px 0;
      background-image: url("{{ asset('/images/webview/footer.png') }}");
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      display: flex;
      justify-content: center;
      align-items: flex-end;
      background-color: #f9f9f9;
    }
  </style>
<!-- Header -->
<header>
  <h1 class="heading">How Loyality Works?</h1>
</header>

<div class="content__inner">
    <!-- Hero -->
    <div class="hero">
      <div class="overlay">
        <div class="heading-holder">
          <h1 class="heading">
            Save from your each rupee spend on 1K Stores!
          </h1>
        </div>
      </div>
    </div>

    <!-- How it works -->
    <div class="how-works">
      <div class="heading-holder">
        <h2 class="heading">How to earn<br />loyality points?</h2>
      </div>
      <br />

      <div class="flex">
        <div class="image-holder">
          <img src="{{ asset('/images/webview/loyality-1.png') }}" />
        </div>

        <div class="content">
        <h4>Refer your friends</h4>
        <p class="bold">For each successful refer, you will get 200 points.</p>
        </div>
      </div>

      <div class="flex">
        <div class="image-holder">
          <img src="{{ asset('/images/webview/loyality-2.png') }}" />
        </div>

        <div class="content">
          <h4>Shop & earn points on each spend.</h4>
          <p class="bold">100 Rupee = 1 Point</p>
        </div>
      </div>
    </div>

    <!-- How it works -->
    <div class="how-works">
      <div class="heading-holder">
        <h2 class="heading">How to use<br />loyality points?</h2>
      </div>
      <br />

      <div class="flex">
        <div class="image-holder">
          <img src="{{ asset('/images/webview/piggy-bank.png') }}" />
        </div>

        <div class="content">
          <h4>Redeem earned points on your next purchase.</h4>
          <p class="bold">4 Point = 1 Rupee</p>
        </div>
      </div>
    </div>

    <div class="faq-holder">
      <div class="heading-holder">
        <h2>FAQ's</h2>
      </div>

      <div class="accordions">
        <div class="accordion">
          <div class="question">
            <p>Why are my reward points not credited to my account?</p>
          </div>

          <div class="answer active">
            <p>
              Points will be transferred to your account after the order has
              been delivered to you.
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="footer">
      <div class="heading-holder">
        <h1 class="heading">Contact us</h1>
      </div>
      <br />

      <div class="full-width">
        <div class="flex">
          <div class="inline icon">
            <img src="{{ asset('images/webview/enquiry.png') }}" />
          </div>

          <div class="inline">
            <span>WRITE EMAIL ON</span>
            <p>support@1knetworks.com</p>
          </div>
        </div>

        <!-- <div class="flex">
          <div class="inline icon">
            <img src="{{ asset('images/webview/call.png') }}" />
          </div>

          <div class="inline">
            <span>WRITE EMAIL ON</span>
            <p>enquiry@niyotail.com</p>
          </div>
        </div> -->
      </div>
    </div>
</div>
    <footer>
    </footer>
  </body>
</html>
