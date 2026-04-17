 <?php

// use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/stuff', function () {
//     $product = ['type'=>'Smartphone','model'=>'Samsung','cost'=>20000];
//     return $product;
// });

// // route parameters
// Route::get('add/{num1}/{num2}',function(string $num1,string $num2){
//     $result = $num1 + $num2;
//     return "The sum of $num1 and $num2 is $result";
// });

// Route::get('/person/{name}',function($name){
//     return $name;
// });

// Route::get('/greet/{name}',function($name){
//     return "Hello $name";
// });
// Route::get('person2/{name?}',function($name=null){
//     return $name;//giving null if no name is provided
// });
// Route::get('person3/{name?}',function($name='LPU'){
//     $name='ABC';
//     return $name;//giving default value if no name is provided
// });
// Route::get('/grade/{marks}',function($marks){
//     if($marks>=80 && $marks<=100){
//         return "Grade A";
//     }
//     elseif($marks>=60 && $marks<80){
//         return "Grade B";
//     }
//     elseif($marks>=40 && $marks<60){
//         return "Grade C";
//     }
//     elseif($marks>=0 && $marks<40){
//         return "Fail";
//     }
//     else{
//         return "Bad Input";
//     }
// });
// // working with Views
// Route::get('/test',function(){
//     return view('test');
// });
// //passing data to views
// Route::view('/pd','test1',["name"=>"LPU","profession"=>"Student"]);

//create a route that will display details of a book ,
//pass data to the views 
//name of the  book
//Author
//Price
//pubilication 
//Edition
// Route::view('/book','bookview',["name"=>"Fundamentals of Larvel","author"=>"Rohith","price"=>1500,"publication"=>"Larvel","edition"=>"1st"]);

// Route::get('/pd2',function(){
//     return view('test1')
//     ->with('name','Rohith')
//     ->with('profession','Full Stack Developer');
// });

// //simple Redirecting

// Route::get('/redirect1',function(){
//     return view('test');
// });
// Route::redirect('/testredirect1','/redirect1'); -->


//parameter redirecting



//redirecting to external website 


//--------------------------------------Practice-----------------------------------------------------------------------------

//Question- create a view to display details of student name, registartion no use redirectint in it, details should be sorted in an array .

//1. create a controller thorugh command , 2. create a view with form, name, email. 1 button , 3. create a route to return view and to execute post method  ,4. create a function in controller, which will help in working of post method.


// task - create a form with product name and product price. , on the click of the button, details filled by user should be displayed on new route with POST method. 

 

// Registartion form



use App\Http\Controllers\StudentController;
 use Illuminate\Support\Facades\Route;
Route::get('/form',function(){
    return view('form');
});
Route::post('/submit',[StudentController::class,'submit']);

//-----template inheritance
// Route::view('/home',function()
// {
//     return view('home');
// });
// Route::get('/about',function()
// {
//     return view('about');
// });

//task - with the help of template inheritance , create 3 diff routes which should extent 1 layout  .


Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});


//current url 
Route::get('/currenturl',function(){
    return url()->current();
});

//framwork url 
Route::get('/frameworkurl',function(){
    echo url('about');
    echo "<br>";
    echo url('/user',10);
});

Route::get('/about', function () {
    return "about page";
});

Route::get('/user/{id}', function ($id) {
    return "User ID: " . $id;
});

//asset url
Route::get('/asseturl',function(){
    return '<img src="'.asset('public/laravel.png').'" alt="Logo">';
});





//asset (CSS file added)
//in public folder create css folder and add style.css file in it




//create a form  of an event of your shcool, apply bf color on the view lables used - name, reg no., section, department, event , the data filler by the used should be displayed on route , '/submit-form' with post method. 
// with current() get the details of url or route.


