<?php

namespace App\Policies;

use App\Models\People;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Auth\Access\HandlesAuthorization;

class PeoplePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\People  $People
     * @return mixed
     */
    public function view(User $user)
    {
        $permission = Permission::where('name', 'Customers_view')->first();
        return $user->hasRole($permission->roles);
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        $permission = Permission::where('name', 'Customers_add')->first();
        return $user->hasRole($permission->roles);
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\People  $People
     * @return mixed
     */
    public function update(User $user)
    {
        $permission = Permission::where('name', 'Customers_edit')->first();
        return $user->hasRole($permission->roles);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\People  $People
     * @return mixed
     */
    public function delete(User $user)
    {
        $permission = Permission::where('name', 'Customers_delete')->first();
        return $user->hasRole($permission->roles);
    }

    public function Client_Report_detail(User $user)
    {
        $permission = Permission::where('name', 'customer_profile')->first();
        return $user->hasRole($permission->roles);
    }
   

    public function Reports_profit(User $user)
    {
        $permission = Permission::where('name', 'Reports_profit')->first();
        return $user->hasRole($permission->roles);
    }

    public function Top_customers(User $user)
    {
        $permission = Permission::where('name', 'Top_customers')->first();
        return $user->hasRole($permission->roles);
    }

    public function pay_due(User $user)
    {
        $permission = Permission::where('name', 'pay_due')->first();
        return $user->hasRole($permission->roles);
    }

    public function pay_sale_return_due(User $user)
    {
        $permission = Permission::where('name', 'pay_sale_return_due')->first();
        return $user->hasRole($permission->roles);
    }


    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\People  $People
     * @return mixed
     */
    public function restore(User $user, People $People)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\People  $People
     * @return mixed
     */
    public function forceDelete(User $user, People $People)
    {
        //
    }
    public function Reports_suppliers(User $user)
    {
        $permission = Permission::where('name', 'Reports_suppliers')->first();
        return $user->hasRole($permission->roles);
    }

    public function pay_supplier_due(User $user)
    {
        $permission = Permission::where('name', 'pay_supplier_due')->first();
        return $user->hasRole($permission->roles);
    }

    public function pay_purchase_return_due(User $user)
    {
        $permission = Permission::where('name', 'pay_purchase_return_due')->first();
        return $user->hasRole($permission->roles);
    }

}
