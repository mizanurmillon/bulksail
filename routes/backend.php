<?php

use App\Http\Controllers\Backend\AdminCartController;
use App\Http\Controllers\Backend\AttributesController;

use App\Http\Controllers\Backend\AttributeValueController;
use App\Http\Controllers\Backend\BusinessController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CityController;
use App\Http\Controllers\Backend\CMS\HandlingFrozenGoods;
use App\Http\Controllers\Backend\CMS\HomePageBanner;
use App\Http\Controllers\Backend\CMS\HowDeliveryWorks;
use App\Http\Controllers\Backend\CMS\HowItWork2;
use App\Http\Controllers\Backend\CMS\HowItWork3;
use App\Http\Controllers\Backend\CMS\HowItWork4;
use App\Http\Controllers\Backend\CMS\HowItWork;
use App\Http\Controllers\Backend\CMS\HowWorkTitle;
use App\Http\Controllers\Backend\CMS\PickupInstructions;
use App\Http\Controllers\Backend\CMS\ProductPageBanner;
use App\Http\Controllers\Backend\CMS\SpecialOrders;
use App\Http\Controllers\Backend\CMS\StayConnectedWithBulksail;
use App\Http\Controllers\Backend\CMS\WhyChooseBulksail;
use App\Http\Controllers\Backend\CountryController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\FreightChargesController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Backend\PDF\InvoiceController;
use App\Http\Controllers\Backend\ProductCategoryController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ProductSubCategoryController;
use App\Http\Controllers\Backend\Settings\DynamicPageController;
use App\Http\Controllers\Backend\Settings\ProfileController;
use App\Http\Controllers\Backend\Settings\SocialLinkController;
use App\Http\Controllers\Backend\Settings\SystemController;
use App\Http\Controllers\Backend\SpecialOrderController;
use App\Http\Controllers\Backend\SpecialProductController;
use App\Http\Controllers\Backend\StateController;
use App\Http\Controllers\Backend\SubCategoryController;
use App\Http\Controllers\Backend\SupplierController;
use Illuminate\Support\Facades\Route;



Route::get('dashboard', [DashboardController::class, 'index'])->middleware(['auth:web', 'admin'])->name('dashboard');
Route::post('/notifications/{notificationId}/read', [DashboardController::class, 'markAsRead'])->name('notifications.markAsRead');
Route::post('/notifications/mark-all-read', [DashboardController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');




//Attribute Routes
Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::resource('attributes', AttributesController::class);
});
//Attribute Value Routes
Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::resource('attribute_values', AttributeValueController::class);
});

//Category Routes
Route::resource('categories', CategoryController::class);
Route::post('/categories/status/{id}', [CategoryController::class, 'status'])->name('categories.status');

//product category route
Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::resource('product_categories', ProductCategoryController::class);
    Route::post('/product_categories/status/{id}', [ProductCategoryController::class, 'status'])->name('product_categories.status');
});

//Sub Category Routes
Route::resource('subcategories', SubCategoryController::class);
Route::post('/subcategories/status/{id}', [SubCategoryController::class,'status'])->name('subcategories.status');

//Product Sub Category Routes
Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::resource('product_subcategories', ProductSubCategoryController::class);
    Route::post('/product_subcategories/status/{id}', [ProductSubCategoryController::class, 'status'])->name('product_subcategories.status');
});
//product Routes
Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::resource('products', ProductController::class);
    Route::post('/products/status/{id}', [ProductController::class, 'Status'])->name('product.status');
    Route::delete('/product/attribute-delete/{id}', [ProductController::class, 'attributeDelete'])->name('product.attribute-delete');
    Route::post('/product/image/delete/{id}', [ProductController::class, 'imageDelete'])->name('product.delete-image');
});
//freightCharges routes
Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::resource('freightCharges', FreightChargesController::class);
});
 //Golbal Route Here---------
 Route::get('/get-sub-category/{id}', [ProductController::class, 'getSubcategory']);
 Route::get('/get-attribute-values/{id}', [AttributeValueController::class, 'getAttributeValues'])->name('get-attribute-value');
 Route::get('/get-product-sub-category/{id}', [ProductController::class, 'getProductSubCategory']);
 //order routes
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
     Route::get('/order', [OrderController::class, 'index'])->name('orders.index');
     Route::post('/order/status/{id}', [OrderController::class, 'changeStatus'])->name('orders.status');
     Route::post('/generate-purchase-order', [OrderController::class, 'generatePO'])->name('generatePO');
     Route::get('/order/show/{id}', [OrderController::class, 'show'])->name('orders.show');
     Route::post('/order/note/{id}', [OrderController::class, 'note'])->name('order.note');

     Route::patch('/update-quantity/{id}', [OrderController::class, 'updateQuantity'])->name('update.quantity');

     Route::post('/order/confirm/{id}', [OrderController::class, 'confirmOrder'])->name('order.confirm');


     Route::post('/order/cancel/{id}', [OrderController::class, 'cancelOrder'])->name('orders.cancel');

     //user order confirm routes require
     Route::get('/confirm/{id}', [OrderController::class, 'confirmUserOrder'])->name('confirm');
     Route::get('/cancel/{id}', [OrderController::class, 'cancelUserOrder'])->name('cancel');

     Route::post('/order.send-email/{id}', [OrderController::class, 'sendEmail'])->name('order.send-email');

 });

 //specialOrders.index
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::get('/special-order', [SpecialOrderController::class, 'index'])->name('special_orders.index');
    Route::get('/special-product/create', [SpecialOrderController::class, 'create'])->name('special_products.create');
    Route::get('/special-order/show/{id}', [SpecialOrderController::class, 'show'])->name('special_orders.show');
    Route::post('/special-order/status/{id}', [SpecialOrderController::class, 'changeStatus'])->name('special_orders.status');
    Route::get('/send.mail/{id}', [SpecialOrderController::class, 'sendMail'])->name('special_orders.send.mail');


    Route::get('/special-order/details/{id}', [SpecialOrderController::class, 'details'])->name('special_orders.details');

 });

 //admin cart routes
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::post('/cart', [AdminCartController::class, 'addCart'])->name('cart.store');
    Route::post('/cart/remove', [AdminCartController::class, 'remove'])->name('cart.remove');
 });

 //admin profile routes
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
 });

 //Why Choose Bulksail routes
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
     Route::resource('whyChooseBulksail', WhyChooseBulksail::class);
     Route::post('/whyChooseBulksail/status/{id}', [WhyChooseBulksail::class, 'changeStatus'])->name('whyChooseBulksail.status');
 });
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
     Route::get('/download/invoice/{id}', [InvoiceController::class, 'invoice'])->name('download.invoice');
 });

 //customer routes
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
     Route::get('/customers', [CustomerController::class, 'index'])->name('customer.index');
     Route::get('/customer/show/{id}', [CustomerController::class, 'show'])->name('customer.show');
 });

 //business routes
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::get('/business', [BusinessController::class, 'index'])->name('business.index');
    route::get('/business/show/{id}', [BusinessController::class, 'show'])->name('business.show');
    Route::post('/business/status/{id}', [BusinessController::class, 'approve'])->name('business.status');
 });

 //Stay Connected With Bulksail routes
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
     Route::resource('stayConnectedWithBulksail', StayConnectedWithBulksail::class);
     Route::post('/stayConnectedWithBulksail/status/{id}', [StayConnectedWithBulksail::class, 'changeStatus'])->name('stayConnectedWithBulksail.status');
 });

 //How Work Title routes
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
     Route::resource('howWorkTitle', HowWorkTitle::class);
     Route::post('/howWorkTitle/status/{id}', [HowWorkTitle::class, 'changeStatus'])->name('howWorkTitle.status');
 });

 //How It Work routes

 //suppliers routes
 Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
     Route::resource('suppliers', SupplierController::class);
     Route::post('/suppliers/status/{id}', [SupplierController::class, 'changeStatus'])->name('suppliers.status');
 });





//special product Routes
Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {

    Route::resource('special-products', SpecialProductController::class);


});
//Settings Routes
Route::controller(ProfileController::class)->group(function () {

    Route::post('/profile/password', 'updatePassword')->name('profile.password');
    Route::post('/profilePicture/update', 'UpdateProfilePicture')->name('profilePicture.update');
});

Route::controller(SystemController::class)->group(function () {
    Route::get('/system/index', 'index')->name('system.index');
    Route::post('/system/update', 'update')->name('system.settingsUpdate');
    Route::post('/system/mailSettingsUpdate', 'mailSettingsUpdate')->name('system.mailSettingsUpdate');
    Route::post('/system/stripeSettingsUpdate', 'stripeSettingsUpdate')->name('system.stripeSettingsUpdate');
});

//Dynamic pages routes
Route::resource('dynamicPages', DynamicPageController::class);
Route::post('/dynamicPages/status/{id}', [DynamicPageController::class, 'changeStatus'])->name('dynamicPages.status');

//Social Link routes
Route::resource('socialLinks', SocialLinkController::class);
Route::post('/socialLinks/status/{id}', [SocialLinkController::class, 'changeStatus'])->name('socialLinks.status');

//CMS routes

Route::resource('homePageBanner', HomePageBanner::class);
Route::post('/homePageBanner/status/{id}', [HomePageBanner::class, 'status'])->name('homePageBannerStatus');

Route::get('/productPageBanner', [ProductPageBanner::class, 'index'])->name('productPageBanner');
Route::post('/productPageBanner/update', [ProductPageBanner::class, 'productPageBannerUpdate'])->name('productPageBannerUpdate');

Route::resource('handlingFrozenGoods', HandlingFrozenGoods::class);
Route::post('/handlingFrozenGoods/update', [HandlingFrozenGoods::class, 'handlingFrozenGoodsUpdate'])->name('handlingFrozenGoodsUpdate');
Route::post('/handlingFrozenGoods/status/{id}', [HandlingFrozenGoods::class, 'status'])->name('handlingFrozenGoodsStatus');

Route::resource('whyChooseBulksail', WhyChooseBulksail::class);
Route::post('/whyChooseBulksail/update', [WhyChooseBulksail::class, 'whyChooseBulksailUpdate'])->name('whyChooseBulksailUpdate');
Route::post('/whyChooseBulksail/status/{id}', [WhyChooseBulksail::class, 'status'])->name('whyChooseBulksailStatus');

Route::resource('howItWorks', HowItWork::class);
Route::post('/howItWorks/update', [HowItWork::class, 'howItWorksUpdate'])->name('howItWorksUpdate');
Route::post('/howItWorks/status/{id}', [HowItWork::class, 'status'])->name('howItWorksStatus');

Route::resource('howItWorks2', HowItWork2::class);
Route::post('/howItWorks2/update', [HowItWork2::class, 'howItWorks2Update'])->name('howItWorks2Update');
Route::post('/howItWorks2/status/{id}', [HowItWork2::class, 'status'])->name('howItWorks2Status');

Route::resource('howItWorks3', HowItWork3::class);
Route::post('/howItWorks3/update', [HowItWork3::class, 'howItWorks3Update'])->name('howItWorks3Update');
Route::post('/howItWorks3/status/{id}', [HowItWork3::class, 'status'])->name('howItWorks3Status');

Route::resource('howItWorks4', HowItWork4::class);
Route::post('/howItWorks4/update', [HowItWork4::class, 'howItWorks4Update'])->name('howItWorks4Update');
Route::post('/howItWorks4/status/{id}', [HowItWork4::class, 'status'])->name('howItWorks4Status');

Route::resource('specialOrders', SpecialOrders::class);
Route::post('/specialOrders/update', [SpecialOrders::class, 'specialOrdersUpdate'])->name('specialOrdersUpdate');
Route::post('/specialOrders/status/{id}', [SpecialOrders::class, 'status'])->name('specialOrdersStatus');

Route::get('/howDeliveryWorks', [HowDeliveryWorks::class, 'index'])->name('howDeliveryWorks');
Route::post('/howDeliveryWorks/update', [HowDeliveryWorks::class, 'howDeliveryWorksUpdate'])->name('howDeliveryWorksUpdate');
Route::post('/howDeliveryWorksImage/update', [HowDeliveryWorks::class, 'updateImages'])->name('howDeliveryWorksImage.update');

Route::get('/pickupInstructions', [PickupInstructions::class, 'index'])->name('pickupInstructions');
Route::post('/pickupInstructions/update', [PickupInstructions::class, 'pickupInstructionsUpdate'])->name('pickupInstructionsUpdate');
Route::post('/pickupInstructionsImage/update', [PickupInstructions::class, 'updateImages'])->name('pickupInstructionsImage.update');

Route::get('/stayConnectedWithBulksail', [StayConnectedWithBulksail::class, 'index'])->name('stayConnectedWithBulksail');
Route::post('/stayConnectedWithBulksail/update', [StayConnectedWithBulksail::class, 'stayConnectedUpdate'])->name('stayConnectedUpdate');

Route::get('/howWorksTitle', [HowWorkTitle::class, 'index'])->name('howWorksTitle');
Route::post('/howWorksTitle/update', [HowWorkTitle::class, 'howWorksTitleUpdate'])->name('howWorksTitleUpdate');


//Country Routes
Route::resource('countries', CountryController::class);
//State Routes
Route::resource('states', StateController::class);
//City Routes
Route::resource('cities', CityController::class);
