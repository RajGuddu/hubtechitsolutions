<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');
$routes->get('/authentication-failed', function(){
    return view('admin/auth-fail');
});
$routes->set404Override(function(){
        echo view('errors/html/error_404_2');
});
$routes->get('404', function(){
    echo view('errors/html/error_404_2');
});

$routes->get('about-us', 'Home::about_us');
$routes->get('courses', 'Home::courses');
$routes->get('course-details/(:any)', 'Home::course_details/$1');
$routes->match(['get','post'],'contact-us', 'Home::contact_us');
$routes->get('terms-and-conditions', 'Home::terms_condition');
$routes->get('privacy-policy', 'Home::privacy_policy');
$routes->match(['get','post'],'home/save_contact_us', 'Home::save_contact_us');
$routes->match(['get','post'],'certificate-verification', 'Home::certificate_verification');
$routes->match(['get','post'],'enroll-internship', 'Home::enroll_internship');
$routes->match(['get','post'],'enrollment-payment-verify', 'Home::enrollment_payment_verify');
$routes->get('intern-pay-success', 'Home::internPaySuccess');

$routes->match(['get','post'],'festival-certificate', 'Home::festival_certificate');
$routes->get('festival-certificate/(:any)', 'Home::festival_certificate/$1');
$routes->get('get-festival-certificate/(:any)', 'MpdfController::get_festival_certificate/$1');
$routes->get('get-festival-certificate/(:any)/(:any)', 'MpdfController::get_festival_certificate/$1/$2');
$routes->get('gallery', 'Home::gallery');
$routes->post('get-districts', 'Home::getDistricts'); //ajax 


$routes->match(['get','post'],'intern-certificate-verification', 'Home::intern_certificate_verification');
$routes->get('vocational-certificate-verification', 'Home::vocational_certificate_verification');
$routes->match(['get','post'],'download-intern-letter/(:num)', 'Home::download_intern_letter/$1');

// examination route for ajax
$routes->post('intern-update-examinee-duration', 'Internship::intern_update_examinee_duration');
$routes->post('intern-exam-save-result', 'Internship::intern_exam_save_result');
$routes->post('vocational-update-examinee-duration', 'VocationalProgram::vocational_update_examinee_duration');
$routes->post('vocational-exam-save-result', 'VocationalProgram::vocational_exam_save_result');
// end examination route for ajax

//test route
$routes->get('testmail', 'Home::testmail');
// $routes->get('testpdf', 'Home::testpdf');
$routes->get('c_p_pdf', 'MpdfController::c_p_pdf'); //cover page
$routes->get('a_c_pdf', 'MpdfController::a_c_pdf'); // attendance cert
$routes->get('i_c_pdf', 'MpdfController::i_c_pdf'); // intern cert
$routes->get('v_c_pdf', 'MpdfController::v_c_pdf'); // vocational Computer cert
$routes->get('fl_pdf', 'MpdfController::fl_pdf'); // festival cert
$routes->get('update', 'Test::update');
// $routes->get('add', 'Test::add');
// $routes->get('refund', 'Test::refund');
// $routes->get('update_refund', 'Test::update_refund');
// $routes->get('shuffle-question-options', 'Test::shuffle_question_options');
$routes->get('reci', 'Test::reci');
$routes->get('r_pdf', 'MpdfController::receipt_pdf');

//internship Student
$routes->group('internship', ['filter' => 'InternAuthCheck'], function($routes){
    $routes->get('dashboard', 'Internship::dashboard');
    $routes->match(['get','post'], 'profile', 'Internship::profile');
    // $routes->get('edit_profile/(:num)', 'Internship::edit_profile/$1');
    $routes->match(['get','post'], 'change-password', 'Internship::change_password');
    $routes->group('', ['filter' => 'internProfileComplete'], function($routes){
        $routes->get('courses', 'Internship::courses');
        $routes->get('update_refund_status/(:num)', 'Internship::update_refund_status/$1');
        $routes->get('view_pdf/(:any)', 'MpdfController::view_pdf/$1');
        $routes->match(['get','post'], 'add-course', 'Internship::add_edit_course');
        $routes->match(['get','post'], 'update-course/(:any)', 'Internship::add_edit_course/$1');
        $routes->match(['get','post'], 'verify_razor_payment', 'Internship::verify_razor_payment');
        $routes->get('payment-success','Internship::payment_success');
        $routes->match(['get','post'], 'exam/(:any)', 'Internship::exam/$1');
        $routes->get('exam-review','Internship::exam_review');
        //pdf url
        $routes->get('cover_page_pdf/(:any)','MpdfController::cover_page_pdf/$1');
        $routes->get('atten_cert_pdf/(:any)','MpdfController::atten_cert_pdf/$1');
        $routes->get('intern_cert_pdf/(:any)','MpdfController::intern_cert_pdf/$1');
        $routes->get('fee_receipt_pdf/(:any)','MpdfController::intern_fee_receipt_pdf/$1');
    });
    $routes->get('logout', 'Internship::logout');
});

// for Vocational Course
$routes->group('vocational', ['filter' => 'InternAuthCheck'], function($routes){
    $routes->group('', ['filter' => 'internProfileComplete'], function($routes){
        $routes->match(['get','post'],'programs', 'VocationalProgram::index');
        $routes->match(['get','post'],'exam-payment-verify', 'VocationalProgram::exam_payment_verify');
        $routes->get('exam_fee_receipt_pdf/(:any)','MpdfController::exam_fee_receipt_pdf/$1');
        $routes->match(['get','post'], 'vexam/(:any)', 'VocationalProgram::exam/$1');
        $routes->match(['get','post'],'courseFee-payment-verify', 'VocationalProgram::courseFee_payment_verify');
        $routes->get('course_fee_receipt_pdf/(:any)','MpdfController::course_fee_receipt_pdf/$1');
        $routes->get('vocational_cert_pdf/(:any)','MpdfController::vocational_cert_pdf/$1');
    });
});
$routes->group('internship', ['filter' => 'InternAlreadyLoggedIn'], function($routes){
    //Add all routes need protected after logged in
    $routes->get('login', 'Internship::login');
    $routes->match(['get','post'], 'register', 'Internship::register');
    $routes->get('verify-email/(:any)', 'Internship::verify_email/$1');
    $routes->match(['get','post'], 'forgot-password', 'Internship::forgot_password');
    $routes->match(['get','post'], 'reset-password/(:any)', 'Internship::reset_password/$1');
});

//Filter on route group
$routes->group('', ['filter' => 'AuthCheck'], function($routes){
    //Add all routes need protected by this filter
    $routes->add('/logout', 'Auth::logout');
    $routes->add('/profile', 'Auth::edit_profile');
    $routes->add('/change-password', 'Auth::change_password');
    $routes->get('/admin', 'Admin::index');
    /******************************Users****************************** */
    $routes->get('/admin/users', 'Admin::users');
    $routes->match(['get','post'],'/admin/add_user', 'Admin::add_user');
    $routes->match(['get','post'],'/admin/edit_user/(:num)', 'Admin::edit_user/$1');
    $routes->match(['get','post'],'/admin/user_profile/(:num)', 'Admin::user_profile/$1');
    $routes->match(['get','post'],'/admin/user_delete/(:num)', 'Admin::user_delete/$1');
    /******************************Users Group****************************** */
    $routes->get('/admin/user_groups', 'Admin::user_groups');
    $routes->match(['get','post'],'/admin/addgroup', 'Admin::addgroup');
    $routes->match(['get','post'],'/admin/editgroup/(:num)', 'Admin::editgroup/$1');
    $routes->match(['get','post'],'/admin/deletegroup/(:num)', 'Admin::deletegroup/$1');
    /****************************setting************************************ */
    $routes->match(['get','post'],'/admin/setting', 'Admin::setting');
    /****************************CMS**************************************** */
    $routes->get('/admin/cms', 'Admin::cms');
    $routes->match(['get','post'],'/admin/add_edit_cms', 'Admin::add_edit_cms');
    $routes->match(['get','post'],'/admin/add_edit_cms/(:num)', 'Admin::add_edit_cms/$1');
    $routes->match(['get','post'],'/admin/delete_cms/(:num)', 'Admin::delete_cms/$1');
    /****************************Blogs**************************************** */
    $routes->get('/admin/blogs', 'Admin::blogs');
    $routes->match(['get','post'],'/admin/add_edit_blog', 'Admin::add_edit_blog');
    $routes->match(['get','post'],'/admin/add_edit_blog/(:num)', 'Admin::add_edit_blog/$1');
    $routes->match(['get','post'],'/admin/delete_blog/(:num)', 'Admin::delete_blog/$1');
    /****************************Faq**************************************** */
    $routes->get('/admin/faq', 'Admin::faq');
    $routes->match(['get','post'],'/admin/add_edit_faq', 'Admin::add_edit_faq');
    $routes->match(['get','post'],'/admin/add_edit_faq/(:num)', 'Admin::add_edit_faq/$1');
    $routes->match(['get','post'],'/admin/delete_faq/(:num)', 'Admin::delete_faq/$1');
    /*********************************Testimonial********************************* */
    $routes->get('/admin/testimonial', 'Admin::testimonial');
    $routes->match(['get','post'],'/admin/add_edit_testimonial', 'Admin::add_edit_testimonial');
    $routes->match(['get','post'],'/admin/add_edit_testimonial/(:num)', 'Admin::add_edit_testimonial/$1');
    $routes->match(['get','post'],'/admin/delete_testimonial/(:num)', 'Admin::delete_testimonial/$1');
    /*********************************Manage Banner********************************* */
    $routes->get('/admin/banner', 'Admin::banner');
    $routes->match(['get','post'],'/admin/add_edit_banner', 'Admin::add_edit_banner');
    $routes->match(['get','post'],'/admin/add_edit_banner/(:num)', 'Admin::add_edit_banner/$1');
    $routes->match(['get','post'],'/admin/delete_banner/(:num)', 'Admin::delete_banner/$1');
    /*********************************Photo Gallery********************************* */
    $routes->match(['get','post'], '/admin/gallery', 'Admin\Gallery::index');
    $routes->match(['get','post'], '/admin/gallery/(:num)', 'Admin\Gallery::index/$1');
    $routes->get('/admin/delete_gallery/(:num)', 'Admin\Gallery::delete_gallery/$1');

    /**********************************Course Management******************************** */
    $routes->get('/admin/course_category', 'Admin::course_category');
    $routes->match(['get','post'],'/admin/course_category_cu', 'Admin::course_category_cu');
    $routes->match(['get','post'],'/admin/course_category_cu/(:num)', 'Admin::course_category_cu/$1');

    $routes->get('/admin/courses', 'Admin::courses');
    $routes->match(['get','post'],'/admin/add_edit_course', 'Admin::add_edit_course');
    $routes->match(['get','post'],'/admin/add_edit_course/(:num)', 'Admin::add_edit_course/$1');
    $routes->match(['get','post'],'/admin/delete_course/(:num)', 'Admin::delete_course/$1');

    $routes->get('/admin/instructor', 'Admin::instructor');
    $routes->match(['get','post'],'/admin/instructor_cu', 'Admin::instructor_cu');
    $routes->match(['get','post'],'/admin/instructor_cu/(:num)', 'Admin::instructor_cu/$1');
    /*****************************festival enquiry & enrollment************************ */
    $routes->match(['get','post'], '/admin/festivals', 'Admin\Festival::index');
    $routes->match(['get','post'], '/admin/festivals/(:num)', 'Admin\Festival::index/$1');
    $routes->get('/admin/delete_festival/(:num)', 'Admin\Festival::delete_festival/$1');

    $routes->get('/admin/contact_us_listing', 'Admin::contact_us_listing');
    $routes->get('/admin/contact_followup_history/(:num)', 'Admin::contact_followup_history/$1');
    $routes->match(['get','post'],'/admin/enq_status/(:num)', 'Admin::enq_status/$1');

    // $routes->get('/admin/enrolled_listing', 'Admin::enrolled_listing');
    /*****************************Institution management*************************** */
    $routes->get('/admin/admissions', 'Admin::admissions');
    $routes->match(['get','post'],'/admin/admissions_cu', 'Admin::admissions_cu');
    $routes->match(['get','post'],'/admin/admissions_cu/(:num)', 'Admin::admissions_cu/$1');
    $routes->get('/admin/admissions_r/(:num)', 'Admin::admissions_r/$1');
    $routes->get('/admin/admissions_d/(:num)', 'Admin::admissions_d/$1');

    $routes->get('/admin/batches', 'Admin::batches');
    $routes->match(['get','post'],'/admin/batch_cu', 'Admin::batch_cu');
    $routes->match(['get','post'],'/admin/batch_cu/(:num)', 'Admin::batch_cu/$1');

    $routes->get('/admin/centers', 'Admin::centers');
    $routes->match(['get','post'],'/admin/center_cu', 'Admin::center_cu');
    $routes->match(['get','post'],'/admin/center_cu/(:num)', 'Admin::center_cu/$1');

    /*************************Internship Management**************************** */
    $routes->match(['get','post'],'/admin/intern-students', 'Admin\Internship::index');
    $routes->match(['get','post'],'/admin/intern-students/(:num)', 'Admin\Internship::index/$1');
    $routes->get('admin/intern-students/reset-search', 'Admin\Internship::reset_search');
    $routes->get('admin/intern-export', 'Admin\Internship::intern_export');
    $routes->get('admin/get_offer_letter_pdf/(:num)', 'MpdfController::get_offer_letter_pdf_for_modal/$1');
    $routes->match(['get','post'],'/admin/refund_amount', 'Admin\Internship::refund_amount');
    $routes->get('admin/update_refund_status/(:num)', 'Admin\Internship::update_refund_status/$1');
    $routes->get('admin/cover_page_pdf/(:any)', 'MpdfController::cover_page_pdf/$1');
    $routes->get('admin/atten_cert_pdf/(:any)','MpdfController::atten_cert_pdf/$1');
    $routes->get('admin/intern_cert_pdf/(:any)','MpdfController::intern_cert_pdf/$1');
    $routes->get('admin/view_pdf/(:any)', 'MpdfController::view_pdf/$1');

    /**************************Intern Course************************************** */
    $routes->match(['get','post'], 'admin/intern_course', 'Admin\InternCourse::index');
    $routes->match(['get','post'], 'admin/intern_course/(:num)', 'Admin\InternCourse::index/$1');
    $routes->get('admin/view_pdf/(:any)', 'MpdfController::view_pdf/$1');
    $routes->get('admin/delete_intern_course/(:num)', 'Admin\InternCourse::delete_intern_course/$1');

    /**************************Vocational Course************************************** */
    $routes->match(['get','post'], 'admin/vocational-course', 'Admin\VocationalCourse::index');
    $routes->match(['get','post'], 'admin/vocational-course/(:num)', 'Admin\VocationalCourse::index/$1');
    // $routes->get('admin/view_pdf/(:any)', 'MpdfController::view_pdf/$1');
    $routes->get('admin/delete_v_course/(:num)', 'Admin\VocationalCourse::delete_v_course/$1');

    /**************************Vocational Question Bank********************************** */
    $routes->match(['get','post'], 'admin/vquestion_bank', 'Admin\VQuestionBank::index');
    $routes->match(['get','post'], 'admin/vquestion_reset_search', 'Admin\VQuestionBank::reset_search');
    /**************************Vocational Student List********************************** */
    $routes->match(['get','post'], 'admin/vstudent', 'Admin\VStudent::index');
    // $routes->match(['get','post'], 'admin/vquestion_reset_search', 'Admin\VQuestionBank::reset_search');
    $routes->get('admin/exam_fee_receipt_pdf/(:any)','MpdfController::exam_fee_receipt_pdf/$1');
    $routes->get('admin/vocational_cert_pdf/(:any)', 'MpdfController::vocational_cert_pdf/$1');
    $routes->get('admin/course_fee_receipt_pdf/(:any)','MpdfController::course_fee_receipt_pdf/$1');

    /**************************Question Bank************************************** */
    $routes->match(['get','post'], 'admin/question_bank', 'Admin\QuestionBank::index');
    $routes->match(['get','post'], 'admin/question_bank/(:num)', 'Admin\QuestionBank::index/$1');
    $routes->match(['get','post'], 'admin/question_reset_search', 'Admin\QuestionBank::reset_search');
    $routes->match(['get','post'], 'admin/delete_question/(:num)', 'Admin\QuestionBank::delete_question/$1');

    /**************************Certificate List*********************************** */
    $routes->get('/admin/certificate_list', 'Admin::certificate_list');
    $routes->match(['get','post'],'/admin/certificate_cu', 'Admin::certificate_cu');
    $routes->match(['get','post'],'/admin/certificate_cu/(:num)', 'Admin::certificate_cu/$1');
    $routes->get('/admin/certificate_d/(:num)', 'Admin::certificate_d/$1');

});
$routes->group('', ['filter' => 'AlreadyLoggedIn'], function($routes){
    //Add all routes need protected after logged in
    $routes->match(['get','post'],'/hockey', 'Auth::login');
});
$routes->group('', ['filter' => 'NoAccessFilter'], function($routes){
    //Add all routes need protected from Direct Access
    $routes->get('/auth/login', 'Auth::login');
    $routes->get('/auth/logout', 'Auth::logout');
});

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
