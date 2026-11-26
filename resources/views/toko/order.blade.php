<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@3.8.3/dist/full.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
    
    <title>Stemanika Olshop | Cart</title>
</head>
<body>
    


<div class="flex w-full h-full">
    <!-- LEFT -->
    <div class="w-20">
        
    

<!-- drawer init and show -->

<div class="mx-6 my-[52px] fixed">

<button data-collapse-toggle="navbar-hamburger" type="button" class="inline-flex items-center justify-center p-2 w-10 h-10 text-sm text-gray-500 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="navbar-hamburger" aria-expanded="false" data-drawer-target="drawer-navigation" data-drawer-show="drawer-navigation" aria-controls="drawer-navigation">
      <span class="sr-only">Open main menu</span>
      <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
      </svg>
</button>
    </div>


<!-- drawer component -->
<div id="drawer-navigation" class="fixed top-0 left-0 z-40 h-full p-4 overflow-y-auto transition-transform -translate-x-full bg-white w-64 dark:bg-gray-800" tabindex="-1" aria-labelledby="drawer-navigation-label">
    <h5 id="drawer-navigation-label" class="text-base font-semibold text-gray-500 uppercase dark:text-gray-400">Menu</h5>
    <button type="button" data-drawer-hide="drawer-navigation" aria-controls="drawer-navigation" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 absolute top-2.5 end-2.5 inline-flex items-center justify-center dark:hover:bg-gray-600 dark:hover:text-white" >
      <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
         <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
      </svg>
      <span class="sr-only">Close menu</span>
   </button>
  <div class="py-4 overflow-y-auto">
      <ul class="space-y-2 font-medium">
         <li>
            <a href="{{route('home')}}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                  <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z"/>
                  <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z"/>
               </svg>
               <span class="ms-3">Dashboard</span>
            </a>
         </li>
         <li>
            <a href="{{route('gallery',1)}}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <svg class="flex-shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                  <path d="M17 5.923A1 1 0 0 0 16 5h-3V4a4 4 0 1 0-8 0v1H2a1 1 0 0 0-1 .923L.086 17.846A2 2 0 0 0 2.08 20h13.84a2 2 0 0 0 1.994-2.153L17 5.923ZM7 9a1 1 0 0 1-2 0V7h2v2Zm0-5a2 2 0 1 1 4 0v1H7V4Zm6 5a1 1 0 1 1-2 0V7h2v2Z"/>
               </svg>
               <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
            </a>
         </li>
         @auth
         <li>
            <a href="{{route('cart')}}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <svg class="flex-shrink-0 w-5 h-5 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 21">
                     <path d="M15 12a1 1 0 0 0 .962-.726l2-7A1 1 0 0 0 17 3H3.77L3.175.745A1 1 0 0 0 2.208 0H1a1 1 0 0 0 0 2h.438l.6 2.255v.019l2 7 .746 2.986A3 3 0 1 0 9 17a2.966 2.966 0 0 0-.184-1h2.368c-.118.32-.18.659-.184 1a3 3 0 1 0 3-3H6.78l-.5-2H15Z"/>
                  </svg>
               <span class="flex-1 ms-3 whitespace-nowrap">Cart</span>
               <span class="inline-flex items-center justify-center w-3 h-3 p-3 ms-3 text-sm font-medium text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-300">{{$cart->count()}}</span>
            </a>
         </li>
         <li>
            <a href="{{route('order')}}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <svg class="flex-shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                  <path d="m17.418 3.623-.018-.008a6.713 6.713 0 0 0-2.4-.569V2h1a1 1 0 1 0 0-2h-2a1 1 0 0 0-1 1v2H9.89A6.977 6.977 0 0 1 12 8v5h-2V8A5 5 0 1 0 0 8v6a1 1 0 0 0 1 1h8v4a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-4h6a1 1 0 0 0 1-1V8a5 5 0 0 0-2.582-4.377ZM6 12H4a1 1 0 0 1 0-2h2a1 1 0 0 1 0 2Z"/>
               </svg>
               <span class="flex-1 ms-3 whitespace-nowrap">Orders</span>
               <span class="inline-flex items-center justify-center w-3 h-3 p-3 ms-3 text-sm font-medium text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-300">{{$order->count()}}</span>
            </a>
         </li>
         <li>
            <a href="{{route('akun',session('id'))}}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <svg class="flex-shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18">
                  <path d="M14 2a3.963 3.963 0 0 0-1.4.267 6.439 6.439 0 0 1-1.331 6.638A4 4 0 1 0 14 2Zm1 9h-1.264A6.957 6.957 0 0 1 15 15v2a2.97 2.97 0 0 1-.184 1H19a1 1 0 0 0 1-1v-1a5.006 5.006 0 0 0-5-5ZM6.5 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9ZM8 10H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
               </svg>
               <span class="flex-1 ms-3 whitespace-nowrap">Settings</span>
            </a>
         </li>
         @endauth
         @guest
         <li>
            <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
               <svg class="flex-shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 16">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 8h11m0 0L8 4m4 4-4 4m4-11h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-3"/>
               </svg>
               <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
            </a>
         </li>
         @endguest
      </ul>
   </div>
</div>
</div>
</div>



    <!-- MID -->
    <div class="flex-1 ml-10">

    <!-- navbar -->
    <div class="navbar bg-base-100 mt-10">

        


  <div class="flex-1">
    <a class="btn btn-ghost text-xl">Stemanika Olshop</a>
  </div>
  <div class="flex-none mr-10">
    <div class="dropdown dropdown-end">
      <div tabindex="0" class="">
      </div>
      @guest
      @else
<!-- Dropdown Cart -->
      <button id="dropdownHoverButton" tabindex="0" role="button" data-dropdown-toggle="dropdownHover" data-dropdown-trigger="hover" class="btn btn-ghost btn-circle" type="button">
         <div class="indicator">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 flex" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            <span class=" badge badge-sm indicator-item">{{$cart->count()}}</span>
         </div>
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
            </svg>
      </button>

<!-- Dropdown menu -->
<div id="dropdownHover" class="hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">
    <div tabindex="0" class="card card-compact w-57 bg-base-100 shadow">
        
    <div class="card-body">
          <span class="font-bold text-lg">{{$cart->count()}} Items</span>
          @foreach($cart as $carts)
          @endforeach
          <div class="card-actions">
                <a href="{{ route('cart') }}"><button class="btn btn-primary">View cart</button></a>
          </div>
        </div>

      </div>
    </div>
</div>

    <div class="dropdown dropdown-end">
      <div tabindex="0"  class="">
      </div>


<!-- Dropdown Account -->
<button id="dropdownDefaultButton" data-dropdown-toggle="dropdown" class="btn btn-ghost btn-circle avatar" type="button">
      <div class="w-11 rounded-full">
      @if(empty($user->image) || $user->image == "Unknown")
         <img alt="Tailwind CSS Navbar component" src="{{ asset('images/avatar.svg') }}" />
         @else
         <img alt="Tailwind CSS Navbar component" src="{{ asset('/storage/posts/'.$user->image) }}" />
         @endif
      </div>
</button>

<!-- Dropdown menu -->
<div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">
    <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDefaultButton">
      <li>
        <a href="{{route('akun',session('id'))}}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Settings</a>
      </li>
      <li>
        <a href="{{route('order')}}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Orders</a>
      </li>
      <li>
        <a href="{{ route('signOut') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Sign out</a>
      </li>
    </ul>
</div>
@endguest    
    </div>
  </div>
</div>



<!--  -->
<table cellpadding="10px" class="">
    <thead>
        <tr>
            <th>
                <a href="{{route('home')}}">Dashboard</a>   
            </th>
            <th>
                <a href="{{route('gallery',1)}}">Product</a>   
            </th>
            @guest
            <th>
                <a href="{{route('login')}}">Sign In</a>
            </th>
           @else
            <th>
                <a href="{{route('cart')}}">Cart</a>
            </th>
            @endguest
        </tr>
    </thead>
</table>

<div class="text-3xl mt-10 mb-5"><b>Pesanan Anda</b></div>



 
<div class="relative overflow-x-auto mt-8 z-[1]">
    <table class="w-full h-[400px] text-l text-left rtl:text-right text-gray-500 dark:text-gray-300">
        <thead class="text-l text-gray-700 dark:text-gray-300 uppercase border-b dark:bg-gray-800">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Date
                </th>
                <th scope="col" class="px-6 py-3">
                    Provider
                </th>
                <th scope="col" class="px-6 py-3">
                    Total Price
                </th>
                <th scope="col" class="px-6 py-3">
                    Order Status
                </th>
                <th scope="col" class="px-6 py-3">
                    Track
                </th>
                <th scope="col" class="px-6 py-3">
                    Payment
                </th>        
                <th scope="col" class="px-6 py-3">
                    Action
                </th>        
            </tr>
        </thead>
        <tbody>
            @foreach ($order as $orders)
            <tr class=" bg-white border-b dark:bg-gray-800 dark:border-gray-700 ">
                <td class="px-6 py-4 text-gray-900 dark:text-white">
                    {{$orders->order_date}}
                </td>
                <td class="px-6 py-4 text-gray-900 dark:text-white">
                    {{$orders->provider}}
                </td>
                <td class="px-6 py-4 text-gray-900 dark:text-white">
                    Rp {{ number_format($orders->total_price, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 text-gray-900 dark:text-white">
                    {{$orders->order_status}}
                </td>
                <td class="px-6 py-4 text-gray-900 dark:text-white">
                    {{$orders->track}}
                </td>
                <td class="px-6 py-4 text-gray-900 dark:text-white">
                    @if($orders->payment_status == "Belum dibayar")
                    @if($orders->order_status == "Paket telah sampai")
                    <a href="{{route('order.payment',$orders->order_id)}}" style="color:white;background-color:green;" class="btn btn-success">Bayar</a>
                    @else
                    <a href="#" style="color:white;background-color:red;" class="btn btn-error">Belum Dibayar</a>
                    @endif
                    @elseif($orders->payment_status == "Sudah dibayar")
                    <a href="#" style="color:white;" class="btn btn-secondary">Sudah Dibayar</a>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-900 dark:text-white">
                    <a style="color:white;" class="btn btn-primary" href="{{route('orderDetails',$orders->order_id)}}">Details</a>
                    @if($orders->payment_status == "Sudah dibayar" && $orders->order_status == "Paket telah sampai")
                    <a style="color:white;background-color:red;" class="btn mt-2 md:mt-0" href="{{route('order.delete',$orders->order_id)}}">Delete</a>
                    @endif
                </td>
           </tr>
           @endforeach
        </tbody>
    </table>
</div>

    

   

</body>
</html>