<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Menu;
use DB;
use Auth;

class restaurantOwnerController extends Controller{

    public function __construct(){
        $this->middleware('auth');
    }

    public function index(){
        return view('restaurant');
    }   

    public function addRestaurantInfo(){
        $r = request();

        $existingRestaurant = Restaurant::where('ownerID', Auth::id())->first();

        if ($existingRestaurant) {
            return redirect()->route('restaurantInfo')->with('addError', 'You can only add one restaurant.');
        }
        
        $r->validate([
            'occasion' => 'array',
            'occasion.*' => 'string',
        ]); 

        $r->validate([
            'requirement' => 'array',
            'requirement.*' => 'string',
        ]); 

        $image = $r->file('image');                                                                                                                    
        $image->move('restaurantImages', $image->getClientOriginalName());           
        $imageName = $image->getClientOriginalName(); 

        $add=Restaurant::create([
            'name'=>$r->name,
            'ownerID'=>Auth::id(),
            'description'=>$r->description,
            'phone'=>$r->phone,
            'address'=>$r->address,
            'offday'=>$r->offday,
            'opening_hour_start'=>$r->opening_hour_start,
            'opening_hour_end'=>$r->opening_hour_end,  
            'cuisine'=>$r->cuisine,
            'ambiance'=>$r->ambiance,
            'occasion'=>$r->input('occasion') ? json_encode($r->input('occasion')) : null,
            'requirement'=>$r->input('requirement') ? json_encode($r->input('requirement')) : null,
            'website_link'=>$r->website_link,
            'image'=>$imageName,
        ]);

        return redirect()->route('restaurantInfo')->with('addSuccess', 'Info added successfully!');

    }

    public function showRestaurantInfo(){
        $restaurants = Restaurant::all()->where('ownerID', Auth::id());
        return view('restaurantOwner.restaurantInfo')->with('restaurants', $restaurants);
    }

    public function editRestaurantInfo($id) {
        $restaurants = Restaurant::all()->where('id',$id);
        return view('restaurantOwner.editRestaurantInfo')->with('restaurants', $restaurants);
    }
    
    public function updateRestaurantInfo() {
        $r = request();
        $restaurants = Restaurant::find($r->id);

        if (!$restaurants) {
            return redirect()->route('restaurantInfo')->with('error', 'Restaurant not found.');
        }
    
        $r->validate([
            'occasion' => 'array',
            'occasion.*' => 'string',
        ]); 

        $r->validate([
            'requirement' => 'array',
            'requirement.*' => 'string',
        ]); 

        if ($r->hasFile('image')) {
            $image = $r->file('image');
            $image->move('restaurantImages', $image->getClientOriginalName());
            $imageName = $image->getClientOriginalName();
            $restaurants->image = $imageName;
        }
    
        $restaurants->name = $r->name;
        $restaurants->description = $r->description;
        $restaurants->phone = $r->phone;
        $restaurants->address = $r->address;
        $restaurants->offday = $r->offday;
        $restaurants->opening_hour_start = $r->opening_hour_start;
        $restaurants->opening_hour_end = $r->opening_hour_end;
        $restaurants->cuisine = $r->cuisine;
        $restaurants->ambiance = $r->ambiance;
        $restaurants->occasion = $r->input('occasion') ? json_encode($r->input('occasion')) : null;
        $restaurants->requirement = $r->input('requirement') ? json_encode($r->input('requirement')) : null;
        $restaurants->website_link = $r->website_link;
        $restaurants->save();
    
        return redirect()->route('restaurantInfo')->with('editSuccess', 'Restaurant Info edited successfully!');
    }
    
    public function addMenu(){
        $r=request();

        $r->validate([
            'diet_restriction' => 'array', // Ensure it’s an array
            'diet_restriction.*' => 'string', // Each value in the array should be a string
        ]); 

        $image=$r->file('image');                                                                                                                    
        $image->move('menuImages',$image->getClientOriginalName());           
        $imageName=$image->getClientOriginalName(); 

        $add=Menu::create([
            'name'=>$r->name,
            'cuisine'=>$r->cuisine,
            'category'=>$r->category,
            'price'=>$r->price,
            'nutrition'=>$r->nutrition,
            'diet_restriction'=>$r->input('diet_restriction') ? json_encode($r->input('diet_restriction')) : null, // Store as JSON
            'image'=>$imageName,
        ]);

        return redirect()->route('menu')->with('addSuccess', 'Menu added successfully!');
    }

    public function showMenu(){
        $menus = Menu::all();
        foreach ($menus as $menu) {
            $dietRestrictions = json_decode($menu->diet_restriction, true);
        }
        return view('restaurantOwner.menu')->with('menus', $menus);        
    }

    public function editMenu($id){
        $menus=Menu::all()->where('id',$id);
        return view('restaurantOwner.editMenu')->with('menus',$menus);
    }

    public function updateMenu(){
        $r=request();

        $r->validate([
            'diet_restriction' => 'array',
            'diet_restriction.*' => 'string',
        ]);

        $menus=Menu::find($r->id);
        
        if($r->file('image')!=''){
            $image=$r->file('image'); 
            $image->move('menuImages',$image->getClientOriginalName());                   
            $imageName=$image->getClientOriginalName(); 
            $recipes->image=$imageName;
        } 

        $menus->name=$r->name;
        $menus->cuisine=$r->cuisine;
        $menus->category=$r->category;
        $menus->price=$r->price;
        $menus->nutrition=$r->nutrition;
        $menus->diet_restriction=$r->diet_restriction ? json_encode($r->input('diet_restriction')) : null;
        $menus->save();
        
        return redirect()->route('menu')->with('editSuccess', 'Recipe edited successfully!');
    }

    public function deleteMenu($id){
        $menu = Menu::find($id);
        $menu->delete();
        return redirect()->route('menu')->with('deleteSuccess', 'Recipe deleted successfully!');
    }

}