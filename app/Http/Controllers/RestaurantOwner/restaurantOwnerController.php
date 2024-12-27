<?php

namespace App\Http\Controllers\RestaurantOwner;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use App\Models\Restaurant;
use App\Models\Menu;
use App\Models\ReviewRating;
use App\Models\Reservation;

class restaurantOwnerController extends Controller{

    public function __construct(){
        $this->middleware('auth');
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
        $ownerID = auth()->user()->id;

        $restaurant = Restaurant::where('ownerID', $ownerID)->first();
        if (!$restaurant) {
            return redirect()->back()->withErrors('You need to add a restaurant first.');
        }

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
            'restaurantID'=>$restaurant->id,
            'description'=>$r->description,
            'cuisine'=>$r->cuisine,
            'category'=>$r->category,
            'price'=>$r->price,
            'diet_restriction'=>$r->input('diet_restriction') ? json_encode($r->input('diet_restriction')) : null, // Store as JSON
            'ingredients'=>$r->ingredients,
            'calories'=>$r->calories,
            'protein'=>$r->protein,
            'carbs'=>$r->carbs,
            'fats'=>$r->fats,
            'image'=>$imageName,
        ]);

        return redirect()->route('menu')->with('addSuccess', 'Menu item added successfully!');
    }

    public function aiAutoFill(Request $request)
    {
        $input = $request->only(['name', 'description', 'ingredients', 'cuisine', 'category', 'diet_restriction']);
    
        // Call the Hugging Face API
        $response = Http::withHeaders([
            'Authorization' => 'Bearer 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',
        ])->post('https://api-inference.huggingface.co/models/meta-llama/Llama-3.2-3B-Instruct/v1/chat/completions', [
            'inputs' => $input,
        ]);
    
        if ($response->successful()) {
            $data = $response->json();
            return response()->json([
                'success' => true,
                'calories' => $data['calories'] ?? 0,
                'protein' => $data['protein'] ?? 0,
                'carbs' => $data['carbs'] ?? 0,
                'fats' => $data['fats'] ?? 0,
            ]);
        }
    
        return response()->json(['success' => false], 500);
    }

    public function showMenu(){
        $menus = Menu::all()->where('restaurantID', Restaurant::where('ownerID', Auth::id())->first()->id);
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
            $menus->image=$imageName;
        } 

        $menus->name=$r->name;
        $menus->description=$r->description;
        $menus->cuisine=$r->cuisine;
        $menus->category=$r->category;
        $menus->price=$r->price;
        $menus->diet_restriction=$r->diet_restriction ? json_encode($r->input('diet_restriction')) : null;
        $menus->ingredients=$r->ingredients;
        $menus->calories=$r->calories;
        $menus->protein=$r->protein;
        $menus->carbs=$r->carbs;
        $menus->fats=$r->fats;
        $menus->save();
        
        return redirect()->route('menu')->with('editSuccess', 'Menu item edited successfully!');
    }

    public function deleteMenu($id){
        $menu = Menu::find($id);
        $menu->delete();
        return redirect()->route('menu')->with('deleteSuccess', 'Menu item deleted successfully!');
    }

    public function showReviewRating(){
        $reviews = ReviewRating::all()->where('restaurantID', Restaurant::where('ownerID', Auth::id())->first()->id);
        return view('restaurantOwner.reviewRating')->with('reviews', $reviews);        
    }

    public function showReservation(){
        $reservations = Reservation::all()->where('restaurantID', Restaurant::where('ownerID', Auth::id())->first()->id);
        return view('restaurantOwner.reservation')->with('reservations', $reservations);        
    }

    public function updateStatus(Request $request){
        $reservation = Reservation::find($request->id);
        $reservation->status = $request->status;
        $reservation->save();

        return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
    }

}