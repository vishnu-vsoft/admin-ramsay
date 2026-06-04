<?php

namespace Vanguard\Http\Controllers\Web\Users;

use Illuminate\Http\Request;
use Vanguard\Events\User\Banned;
use Vanguard\Events\User\UpdatedByAdmin;
use Vanguard\Http\Controllers\Controller;
use Vanguard\Http\Requests\User\UpdateDetailsRequest;
use Vanguard\Repositories\User\UserRepository;
use Vanguard\Support\Enum\UserStatus;
use Vanguard\User;
use Vanguard\City;
use Vanguard\Address;
use Vanguard\CrmContacts;
/**
 * Class UserDetailsController
 * @package Vanguard\Http\Controllers\Users
 */
class DetailsController extends Controller
{
    /**
     * @var UserRepository
     */
    private $users;

    /**
     * UsersController constructor.
     * @param UserRepository $users
     */
    public function __construct(UserRepository $users)
    {
        $this->users = $users;
    }

    /**
     * Updates user details.
     *
     * @param User $user
     * @param UpdateDetailsRequest $request
     * @return mixed
     */
    public function update(User $user, UpdateDetailsRequest $request)
    {
        $data = $request->all();

        if (! data_get($data, 'country_id')) {
            $data['country_id'] = null;
        }

        if($request->input('city_id') != ""){
        $city = City::where('id', $request->input('city_id'))->first();
        $city['name'] = $city['name'];
    }else{
        $city['name'] ="";
    }

if($user->address_id == 0){
    $address = new Address();
    $address->country_id = $request->input('country_id');
    $address->city_id = $request->input('city_id');
    $address->city_name = $city['name'];
    $address->line1 = $request->input('address');
    $address->line2 = $request->input('client_region');
    $address->save();
    $data['address_id'] =  $address->id;

} else {
        $address = array(
        'country_id' => $request->input('country_id'),
        'city_id' => $request->input('city_id'),
        'city_name' => $city['name'],
        'line1' => $request->input('address'),
        'line2' => $request->input('client_region')
        );
        $add = Address::where('id', $user->address_id)->update($address);
    }
        if($data['company_id'] != 0){
            $company = CrmContacts::where('id', $data['company_id'])->first();
            $data['company_name'] =  $company['company_name'];
        }

        $this->users->update($user->id, $data);
        $this->users->setRole($user->id, $request->role_id);

        event(new UpdatedByAdmin($user));

        // If user status was updated to "Banned",
        // fire the appropriate event.
        if ($this->userWasBanned($user, $request)) {
            event(new Banned($user));
        }

        return redirect()->back()
            ->withSuccess(__('User updated successfully.'));
    }

    /**
     * Check if user is banned during last update.
     *
     * @param User $user
     * @param Request $request
     * @return bool
     */
    private function userWasBanned(User $user, Request $request)
    {
        return $user->status != $request->status
            && $request->status == UserStatus::BANNED;
    }
}
