<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| User Interface Routes
|--------------------------------------------------------------------------
*/

Route::get('invoice', function () {
  return view('frontend.service.invoice');
});



Route::post('/push-notification/store-endpoint', 'FrontEnd\PushNotificationController@store');
// cron job for sending expiry mail
Route::get('/subcheck', 'CronJobController@expired')->name('cron.expired');

Route::get('/change-language', 'FrontEnd\MiscellaneousController@changeLanguage')->name('change_language');

Route::post('/store-subscriber', 'FrontEnd\MiscellaneousController@storeSubscriber')->name('store_subscriber');

// Co-op Bank STK Push gateway (push-and-poll; used by both service orders and membership)
Route::get('/payments/coop/wait/{reference}', 'FrontEnd\PaymentGateway\CoopController@wait')->name('payments.coop.wait');
Route::get('/payments/coop/status/{reference}', 'FrontEnd\PaymentGateway\CoopController@status')->name('payments.coop.status');
Route::post('/payments/coop/callback/{secret}', 'FrontEnd\PaymentGateway\CoopController@callback')->name('payments.coop.callback');

// SEO: sitemap + robots (machine-facing, no language middleware)
Route::get('/sitemap.xml', 'FrontEnd\SitemapController@index')->name('sitemap');
Route::get('/robots.txt', 'FrontEnd\SitemapController@robots')->name('robots');
Route::middleware('change.lang')->group(function () {
  Route::get('/', 'FrontEnd\HomeController@index')->name('index');
  Route::get('/pricing', 'FrontEnd\HomeController@pricing')->name('pricing');
  Route::get('/services', 'FrontEnd\ClientService\ServiceController@index')->name('services')->middleware('isServices');

  Route::get('/search-service', 'FrontEnd\ClientService\ServiceController@search_service')->name('search-service')->middleware('isServices');

  Route::middleware('isServices')->prefix('/service/{slug}')->group(function () {
    Route::post('/update-wishlist', 'FrontEnd\ClientService\ServiceController@updateWishlist')->name('service.update_wishlist');

    Route::get('/{id}', 'FrontEnd\ClientService\ServiceController@show')->name('service_details');

    Route::post('{id}/payment-form', 'FrontEnd\ClientService\ServiceController@paymentFormCheck')->name('service.payment_form.check');
    Route::get('{id}/payment-form', 'FrontEnd\ClientService\ServiceController@paymentForm')->name('service.payment_form');

    Route::prefix('/place-order')->group(function () {
      Route::post('', 'FrontEnd\ClientService\OrderProcessController@index')->name('service.place_order');

      Route::get('/paypal/notify', 'FrontEnd\PaymentGateway\PayPalController@notify')->name('service.place_order.paypal.notify');

      Route::get('/instamojo/notify', 'FrontEnd\PaymentGateway\InstamojoController@notify')->name('service.place_order.instamojo.notify');

      Route::get('/paystack/notify', 'FrontEnd\PaymentGateway\PaystackController@notify')->name('service.place_order.paystack.notify');

      Route::get('/flutterwave/notify', 'FrontEnd\PaymentGateway\FlutterwaveController@notify')->name('service.place_order.flutterwave.notify');

      Route::post('/razorpay/notify', 'FrontEnd\PaymentGateway\RazorpayController@notify')->name('service.place_order.razorpay.notify');

      Route::get('/mercadopago/notify', 'FrontEnd\PaymentGateway\MercadoPagoController@notify')->name('service.place_order.mercadopago.notify');

      Route::get('/mollie/notify', 'FrontEnd\PaymentGateway\MollieController@notify')->name('service.place_order.mollie.notify');

      Route::post('/paytm/notify', 'FrontEnd\PaymentGateway\PaytmController@notify')->name('service.place_order.paytm.notify');

      Route::get('/complete', 'FrontEnd\ClientService\OrderProcessController@complete')->name('service.place_order.complete');

      Route::get('/cancel', 'FrontEnd\ClientService\OrderProcessController@cancel')->name('service.place_order.cancel');
    });
  });

  Route::post('/service/{id}/store-review', 'FrontEnd\ClientService\ServiceController@storeReview')->name('service.store_review');

  Route::get('/payment-form', 'FrontEnd\PayController@index')->name('payment_form');

  Route::prefix('/pay')->group(function () {
    Route::post('', 'FrontEnd\PayController@pay')->name('pay');

    Route::get('/paypal/notify', 'FrontEnd\PaymentGateway\PayPalController@notify')->name('pay.paypal.notify');

    Route::get('/instamojo/notify', 'FrontEnd\PaymentGateway\InstamojoController@notify')->name('pay.instamojo.notify');

    Route::get('/paystack/notify', 'FrontEnd\PaymentGateway\PaystackController@notify')->name('pay.paystack.notify');

    Route::get('/flutterwave/notify', 'FrontEnd\PaymentGateway\FlutterwaveController@notify')->name('pay.flutterwave.notify');

    Route::post('/razorpay/notify', 'FrontEnd\PaymentGateway\RazorpayController@notify')->name('pay.razorpay.notify');

    Route::get('/mercadopago/notify', 'FrontEnd\PaymentGateway\MercadoPagoController@notify')->name('pay.mercadopago.notify');

    Route::get('/mollie/notify', 'FrontEnd\PaymentGateway\MollieController@notify')->name('pay.mollie.notify');

    Route::post('/paytm/notify', 'FrontEnd\PaymentGateway\PaytmController@notify')->name('pay.paytm.notify');

    Route::get('/complete', 'FrontEnd\PayController@complete')->name('pay.complete');

    Route::get('/cancel', 'FrontEnd\PayController@cancel')->name('pay.cancel');
  });

  Route::prefix('talents')->group(function () {
    Route::get('/', 'FrontEnd\SellerController@index')->name('frontend.sellers');
    Route::post('contact/message', 'FrontEnd\SellerController@contact')->name('seller.contact.message');
  });
  Route::prefix('sellers')->group(function () {
    Route::get('/', function () {
      return redirect()->route('frontend.sellers', request()->query(), 301);
    });
    Route::post('contact/message', 'FrontEnd\SellerController@contact');
  });
  Route::get('talent/{username}', 'FrontEnd\SellerController@details')->name('frontend.seller.details');
  Route::get('seller/{username}', function ($username) {
    return redirect()->route('frontend.seller.details', array_merge(['username' => $username], request()->query()), 301);
  });
  Route::get('followers/{username}', 'FrontEnd\SellerController@followers')->name('frontend.seller.followers');
  Route::get('followings/{username}', 'FrontEnd\SellerController@following')->name('frontend.seller.followings');
  Route::get('follow-seller/', 'FrontEnd\SellerController@follow_seller')->name('frontend.seller.follow-seller');
  Route::get('unfollow-seller/', 'FrontEnd\SellerController@unfollow_seller')->name('frontend.seller.unfollow-seller');


  Route::prefix('/blog')->group(function () {
    Route::get('', 'FrontEnd\BlogController@index')->name('blog');

    Route::get('/post/{slug}/{id}', 'FrontEnd\BlogController@show')->name('blog.post_details');
  });

  Route::get('/about', 'FrontEnd\AboutUsController@index')->name('aboutus');
  Route::get('/faq', 'FrontEnd\FaqController@faq')->name('faq');

  Route::prefix('/contact')->group(function () {
    Route::get('', 'FrontEnd\ContactController@contact')->name('contact');

    Route::post('/send-mail', 'FrontEnd\ContactController@sendMail')->name('contact.send_mail')->withoutMiddleware('change.lang');
  });
});


Route::post('/advertisement/{id}/count-view', 'FrontEnd\MiscellaneousController@countAdView');

Route::get('login/facebook/callback', 'FrontEnd\UserController@handleFacebookCallback');
Route::get('login/google/callback', 'FrontEnd\UserController@handleGoogleCallback');
Route::prefix('/user')->middleware(['guest:web', 'change.lang'])->group(function () {
  Route::prefix('/login')->group(function () {
    // user redirect to login page route
    Route::get('', 'FrontEnd\UserController@login')->name('user.login');

    // user login via facebook route
    Route::prefix('/facebook')->group(function () {
      Route::get('', 'FrontEnd\UserController@redirectToFacebook')->name('user.login.facebook');

      Route::get('/callback', 'FrontEnd\UserController@handleFacebookCallback');
    });

    // user login via google route
    Route::prefix('/google')->group(function () {
      Route::get('', 'FrontEnd\UserController@redirectToGoogle')->name('user.login.google');

      Route::get('/callback', 'FrontEnd\UserController@handleGoogleCallback');
    });
  });

  // user login submit route
  Route::post('/login-submit', 'FrontEnd\UserController@loginSubmit')->name('user.login_submit')->withoutMiddleware('change.lang')->middleware('throttle:6,1');

  // user forget password route
  Route::get('/forget-password', 'FrontEnd\UserController@forgetPassword')->name('user.forget_password');

  // send mail to user for forget password route
  Route::post('/send-forget-password-mail', 'FrontEnd\UserController@forgetPasswordMail')->name('user.send_forget_password_mail')->withoutMiddleware('change.lang')->middleware('throttle:5,1');

  // reset password route
  Route::get('/reset-password', 'FrontEnd\UserController@resetPassword');

  // user reset password submit route
  Route::post('/reset-password-submit', 'FrontEnd\UserController@resetPasswordSubmit')->name('user.reset_password_submit')->withoutMiddleware('change.lang')->middleware('throttle:6,1');

  // user redirect to signup page route
  Route::get('/signup', 'FrontEnd\UserController@signup')->name('user.signup');
  Route::get('/signup/{mode}', 'FrontEnd\UserController@signupForm')->where('mode', 'job-seeker|employer|gig-freelancer|both')->name('user.signup.form');

  // user signup submit route
  Route::post('/signup-submit', 'FrontEnd\UserController@signupSubmit')->name('user.signup_submit')->withoutMiddleware('change.lang')->middleware('throttle:10,1');

  // signup verify route
  Route::get('/signup-verify/{token}', 'FrontEnd\UserController@signupVerify')->withoutMiddleware('change.lang');
});

Route::prefix('/user')->middleware(['auth:web', 'account.status', 'change.lang'])->group(function () {
  // user redirect to dashboard route
  Route::get('/dashboard', 'FrontEnd\UserController@redirectToDashboard')->name('user.dashboard');
  Route::get('/followings', 'FrontEnd\UserController@followings')->name('user.followings');

  // edit profile route
  Route::get('/edit-profile', 'FrontEnd\UserController@editProfile')->name('user.edit_profile');

  // update profile route
  Route::post('/update-profile', 'FrontEnd\UserController@updateProfile')->name('user.update_profile')->withoutMiddleware('change.lang');

  Route::get('/job-seeker-profile', 'FrontEnd\UserController@editJobSeekerProfile')->name('user.job_seeker_profile.edit');
  Route::get('/job-seeker-profile/cv', 'FrontEnd\UserController@downloadJobSeekerCv')->name('user.job_seeker_profile.cv');
  Route::post('/job-seeker-profile', 'FrontEnd\UserController@updateJobSeekerProfile')->name('user.job_seeker_profile.update')->withoutMiddleware('change.lang');
  Route::post('/enable-job-seeker-profile', 'FrontEnd\UserController@enableJobSeekerMode')->name('user.profile_modes.enable_job_seeker');
  Route::post('/enable-gig-freelancer-profile', 'FrontEnd\UserController@enableGigFreelancerMode')->name('user.profile_modes.enable_gig_freelancer');

  Route::get('/employer-profile', 'FrontEnd\UserController@editEmployerProfile')->name('user.employer_profile.edit');
  Route::post('/employer-profile', 'FrontEnd\UserController@updateEmployerProfile')->name('user.employer_profile.update')->withoutMiddleware('change.lang');
  Route::post('/enable-employer-profile', 'FrontEnd\UserController@enableEmployerMode')->name('user.profile_modes.enable_employer');

  Route::middleware('exists.password')->group(function () {
    // change password route
    Route::get('/change-password', 'FrontEnd\UserController@changePassword')->name('user.change_password');

    // update password route
    Route::post('/update-password', 'FrontEnd\UserController@updatePassword')->name('user.update_password')->withoutMiddleware('change.lang');
  });

  // service orders route
  Route::get('/service-orders', 'FrontEnd\UserController@serviceOrders')->name('user.service_orders')->middleware('isServices');
  Route::get('service-orders/raise-request/{id}/{status}', 'FrontEnd\UserController@raise_request')->name('user.service_order.raise_request');
  Route::post('service-orders/raise-dispute/{id}', 'FrontEnd\UserController@raiseDispute')->name('user.service_order.raise_dispute')->withoutMiddleware('change.lang');

  Route::prefix('/service-order/{id}')->middleware(['has.access', 'isServices'])->group(function () {
    // service order details route
    Route::get('/details', 'FrontEnd\UserController@serviceOrderDetails')->name('user.service_order.details');

    // message of service order route
    Route::get('/message', 'FrontEnd\UserController@message')->name('user.service_order.message');

    Route::post('/store-message', 'FrontEnd\UserController@storeMessage')->name('user.service_order.store_message')->withoutMiddleware('has.access');

    // private invoice download (scoped to the buyer in the controller)
    Route::get('/invoice', 'FrontEnd\UserController@serviceInvoice')->name('user.service_order.invoice')->withoutMiddleware('has.access');
  });

  Route::middleware('isServices')->prefix('/service-wishlist')->group(function () {
    // service wishlist route
    Route::get('', 'FrontEnd\UserController@serviceWishlist')->name('user.service_wishlist');

    // remove service from wishlist route
    Route::post('/remove-service/{service_id}', 'FrontEnd\UserController@removeService')->name('user.service_wishlist.remove_service');
  });

  // support tickets route
  Route::middleware('isSupportTicket')->prefix('/support-tickets')->group(function () {
    Route::get('', 'FrontEnd\UserController@tickets')->name('user.support_tickets');

    Route::get('/create-ticket', 'FrontEnd\UserController@createTicket')->name('user.support_tickets.create');

    Route::post('/store-temp-file', 'FrontEnd\UserController@storeTempFile')->name('user.support_tickets.store_temp_file');

    Route::post('/store-ticket', 'FrontEnd\UserController@storeTicket')->name('user.support_tickets.store');
  });

  Route::get('/support-ticket/{id}/conversation', 'FrontEnd\UserController@ticketConversation')->name('user.support_ticket.conversation')->middleware('isSupportTicket');

  Route::post('/support-ticket/{id}/reply', 'FrontEnd\UserController@ticketReply')->name('user.support_ticket.reply')->middleware('isSupportTicket');

  // user logout attempt route
  Route::get('/logout', 'FrontEnd\UserController@logoutSubmit')->name('user.logout')->withoutMiddleware('change.lang');
});

// service unavailable route
Route::get('/service-unavailable', 'FrontEnd\MiscellaneousController@serviceUnavailable')->name('service_unavailable')->middleware('exists.down');


/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('/admin')->middleware('guest:admin')->group(function () {
  // admin redirect to login page route
  Route::get('/', 'BackEnd\AdminController@login')->name('admin.login');

  // admin login attempt route
  Route::post('/auth', 'BackEnd\AdminController@authentication')->name('admin.auth')->middleware('throttle:6,1');

  // admin forget password route
  Route::get('/forget-password', 'BackEnd\AdminController@forgetPassword')->name('admin.forget_password');

  // send mail to admin for forget password route
  Route::post('/mail-for-forget-password', 'BackEnd\AdminController@forgetPasswordMail')->name('admin.mail_for_forget_password')->middleware('throttle:5,1');

  // two-factor login challenge (password verified, awaiting second factor)
  Route::get('/two-factor/challenge', 'BackEnd\Auth\TwoFactorController@challenge')->name('admin.2fa.challenge');
  Route::post('/two-factor/challenge', 'BackEnd\Auth\TwoFactorController@verifyChallenge')->name('admin.2fa.verify')->middleware('throttle:6,1');
});



/*
|--------------------------------------------------------------------------
| Custom Page Route For UI
|--------------------------------------------------------------------------
*/
Route::get('/{slug}', 'FrontEnd\PageController@page')->name('dynamic_page')->middleware('change.lang');

// fallback route
Route::fallback(function () {
  //
})->middleware('change.lang');
