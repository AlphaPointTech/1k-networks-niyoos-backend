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
    <title>How 1K Mall works</title>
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
      justify-content: center;
      background-color: #398BFD;
      padding: 15px 25px 15px;
    }

    .hero {
      background-image: url("{{ asset('images/webview/background-image.png') }}");
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      height: 400px;
      width: 100%;
      margin-top: 40px;
    }
    .hero .overlay {
      background-color: rgba(0, 0, 0, 0.6);
      padding: 20px 20px 20px 20px;
      color: #fff;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      flex-direction: column;
      text-align: left;
      height: 100%;
    }

    .how-works {
      padding: 10px 20px 10px 20px;
      margin: 30px 0 0 0;
    }
    .how-works .heading-holder {
      margin-bottom: 10px;
      /* color: #FF8C00; */
    }

    .how-works .steps {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: flex-start;
      column-gap: 5px;
      margin-bottom: 60px;
    }
    .how-works .steps h2 {
        color: #398BFD;
    }
    .how-works .steps img {
        margin-top: 15px;
        margin-bottom: 15px;
    }

    .footer {
      background-color: #f9f9f9;
      padding: 40px 5%;
    }
    .footer .heading-holder {
      padding: 20px 0;
      text-align: left;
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
    <img src="{{ asset('/images/webview/1kmall.svg') }}" />
</header>

<div class="content__inner">
    <!-- Hero -->
    <div class="hero">
      <div class="overlay">
        <h1 class="heading">
        Shop for products beyond your daily needs from your favourite 1K Kirana store.
        </h1>
        <br />
        <p class="text">Delivery time: 5-7 business days</p>
      </div>
    </div>

    <!-- How it works -->
    <div class="how-works">
      <div class="heading-holder">
        <h2 class="heading">How it works?</h2>
      </div>
      <br />

      <div class="steps">
        <h2>Step 1</h2>
        <img src="{{ asset('/images/webview/explore.svg') }}" height="150px" />
        <p>Explore & order products beyond your daily needs from 1K mall.</p>
      </div>

    <div class="steps">
        <h2>Step 2</h2>
        <img src="{{ asset('/images/webview/delivery.svg') }}" height="150px" />
        <p>Products are delivered to you nearest 1K Kirana store within 4-5 business days.</p>
      </div>

            <div class="steps">
        <h2>Step 3</h2>
        <img src="{{ asset('/images/webview/notify.svg') }}" height="150px" />
        <p> We notify you about the pickup date and time.</p>
      </div>

            <div class="steps">
        <h2>Step 4</h2>
        <img src="{{ asset('/images/webview/collect.svg') }}" height="150px" />
        <p>Collect & pay for your products from the store and enjoy.</p>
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
