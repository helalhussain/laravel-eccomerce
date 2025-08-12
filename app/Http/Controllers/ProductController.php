<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Session;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query();
        if ($request->has('category')) {
            $products = $products->whereHas('categories', fn($query) => $query->where('slug', $request->category));
        }
        $products = $products->paginate(8);

        if ($request->ajax()) {
            return view('products.product', compact('products'));
        }
        return view('products.index', compact('products'));
    }
    public function getProduct(Request $request)
    {
        session()->forget('location');
        $paginate = 2;
        $products = Product::query();
        // if ($request->has('professions') && !empty($request->get('professions'))) {
        //     $therapists = $therapists->whereHas('professions', fn($q) => $q->whereIn('slug', $request->get('professions')));
        // }
        // if ($request->has('sessions') && !empty($request->get('sessions'))) {
        //     $therapists = $therapists->whereHas('sessions', fn($q) => $q->whereIn('slug', $request->get('sessions')));
        // }
        // if ($request->has('languages') && !empty($request->get('languages'))) {
        //     $therapists = $therapists->whereHas('languages', fn($q) => $q->whereIn('slug', $request->get('languages')));
        // }
        // if ($request->has('accessibilities') && !empty($request->get('accessibilities'))) {
        //     $therapists = $therapists->whereHas('accessibilities', fn($q) => $q->whereIn('slug', $request->get('accessibilities')));
        // }
        // if ($request->has('concessions') && !empty($request->get('concessions'))) {
        //     $therapists = $therapists->whereHas('concessions', fn($q) => $q->whereIn('slug', $request->get('concessions')));
        // }

        // $therapistIds = array_merge(
        //     $professionTherapistIds ?? [],
        //     $professionsTherapistIds ?? [],
        //     $sessionsTherapistIds ?? [],
        //     $languagesTherapistIds ?? [],
        //     $accessibilitiesTherapistIds ?? [],
        //     $concessionsTherapistIds ?? []
        // );

        // if(count($therapistIds) > 0) {
        //     $therapists   = $therapists->whereIn('id', $therapistIds);
        // }

        // $therapists = $therapists->approved()->status();

        // if ($request->has('location') && !empty($request->get('location'))) {
        //     $location = getLocation($request->get('location'));

        // if(gettype($location) === 'object') {
        //     $latitudeFrom  = $location->lat;
        //     $longitudeFrom = $location->lng;

        //     $finalTherapistIds = [];
        //     foreach ($therapists->get() as $therapist) {
        //         $latitudeTo  = $therapist->latitude_address;
        //         $longitudeTo = $therapist->longitude_address;

        // if($latitudeTo != null && $longitudeTo != null) {
        // Calculate distance between latitude and longitude
        // $theta = $longitudeFrom - $longitudeTo;
        // $dist  = sin(deg2rad($latitudeFrom)) * sin(deg2rad($latitudeTo)) +  cos(deg2rad($latitudeFrom)) * cos(deg2rad($latitudeTo)) * cos(deg2rad($theta));
        // $dist  = acos($dist);
        // $dist  = rad2deg($dist);
        // $miles = $dist * 60 * 1.1515;

        // if ($request->has('distance') && !empty($request->get('distance'))) {
        //     if ($miles <= $request->distance) {
        //         self::createPostCodeTherapist($request->location, $therapist->id, $miles);
        //         array_push($finalTherapistIds, $therapist->id);
        //     }
        // }
        // else {
        //     self::createPostCodeTherapist($request->location, $therapist->id, $miles);
        //     array_push($finalTherapistIds, $therapist->id);
        // }
        //     }
        // }

        //         $therapists = Therapist::with(['user', 'distances:location,therapist_id,distance'])
        //                         ->whereIn('id', $finalTherapistIds)
        //                         ->orderBy(
        //                             TherapistDistance::select('distance')
        //                             ->where('location', $request->location)
        //                             ->whereColumn('therapists.id', 'therapist_distances.therapist_id')
        //                             ->take(1)
        //                         );
        //         //
        //         session()->put('location', $request->location);
        //     }
        // }
        // else {
        //     $therapists = $therapists->latest('id');
        // }
        return $products->paginate($paginate);
    }

    public function show(string $id)
    {
        // return session()->get('wish');
        // return session()->get('cart');
        $view = Product::find($id);
        $similar_products = Product::all();
        return view('products.view_product', compact('view', 'similar_products'));
    }
    public function similar_product()
    {

    }
}
