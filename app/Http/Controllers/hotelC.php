<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use App\Models\Hotel;
use App\Models\Chambre;
use App\Models\Reservation;

class hotelC extends Controller
{
    public function index()
    {
        return view('indexV');
    }

    public function lsthotels()
    {
        return view('lsthotelV', ['hotels' => Hotel::all()]);
    }

    public function rechercher(Request $request)
    {
        $id = $request->cbohotel;
        if ($id != '') {
            $hotelToFind = Hotel::find($id);
            return view('rechercherV', ['hotels' => Hotel::all(), 'hotelToFind' => $hotelToFind]);
        }

        return view('rechercherV', ['hotels' => Hotel::all()]);
    }

    public function reservationSaisir(Request $request)
    {
        $deb = null;
        $fin = null;
        $lesChambresDispos = null;
        $leHotelSelect = null;
        if ($request->cbohotel != null) {
            $deb = $request->datedebut;
            $fin = $request->datefin;
            $hotel_id = $request->cbohotel;
            $leHotelSelect = $hotel_id;
            $lesChambresDispos = Chambre::where('hotel_id', $hotel_id)->whereNotIn('id', function ($query) use ($deb, $fin, $hotel_id) {
                $query->select('chambre_reservation.chambre_id')
                    ->from('reservations')
                    ->join('chambre_reservation', 'reservations.id', '=', 'chambre_reservation.reservation_id')
                    ->where('reservations.hotel_id', '=', $hotel_id)
                    ->where('reservations.datedebut', '<', $fin)
                    ->where('reservations.datefin', '>', $deb);
            })
                ->get();
        }
        return view('reservationV', ['hotels' => Hotel::all(), 'leHotelSelect' => $leHotelSelect, 'leschambres' => $lesChambresDispos, 'debut' => $deb, 'fin' => $fin]);

    }

    public function reservationCreer(Request $request)
    {
        $data = new reservation();
        //var_dump(session('client'));
        $data->client_id = session('client')->id;
        $data->datedebut = $request->datedebut;
        $data->datefin = $request->datefin;
        $data->hotel_id = $request->hotel_id;
        $data->save();
        $lastid = DB::getPdo()->lastInsertId();

        $data->id = $lastid;

        $chambre_ids = $request->input('chambre_ids');
        $data->chambres()->attach($chambre_ids);

        $data->save();

        return view('reservationfaiteV', ['resa' => $data]);
    }
}
