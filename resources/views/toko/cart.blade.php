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


<!-- modal checkout -->
<!-- You can open the modal using ID.showModal() method -->
<button id="checkoutButton" class="btn bg-white dark:bg-gray-800 fixed rounded-lg mx-5 mt-[640px]" onclick="my_modal_4.showModal()">
    <svg viewBox="0 0 24 24" class="w-10 h-10" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M10 19H6.2C5.0799 19 4.51984 19 4.09202 18.782C3.71569 18.5903 3.40973 18.2843 3.21799 17.908C3 17.4802 3 16.9201 3 15.8V8.2C3 7.07989 3 6.51984 3.21799 6.09202C3.40973 5.71569 3.71569 5.40973 4.09202 5.21799C4.51984 5 5.0799 5 6.2 5H17.8C18.9201 5 19.4802 5 19.908 5.21799C20.2843 5.40973 20.5903 5.71569 20.782 6.09202C21 6.51984 21 7.0799 21 8.2V8.5M9 9.5V8.5M9 9.5H11.0001M9 9.5C7.88279 9.49998 7.00244 9.62616 7.0001 10.8325C6.99834 11.7328 7.00009 12 9.00009 12C11.0001 12 11.0001 12.2055 11.0001 13.1667C11.0001 13.889 11 14.5 9 14.5M9 15.5V14.5M9 14.5L7.0001 14.5M14 10H17M14 20L16.025 19.595C16.2015 19.5597 16.2898 19.542 16.3721 19.5097C16.4452 19.4811 16.5147 19.4439 16.579 19.399C16.6516 19.3484 16.7152 19.2848 16.8426 19.1574L21 15C21.5523 14.4477 21.5523 13.5523 21 13C20.4477 12.4477 19.5523 12.4477 19 13L14.8426 17.1574C14.7152 17.2848 14.6516 17.3484 14.601 17.421C14.5561 17.4853 14.5189 17.5548 14.4903 17.6279C14.458 17.7102 14.4403 17.7985 14.405 17.975L14 20Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
    <p>Checkout</p>
</button>
<dialog id="my_modal_4" class="modal modal-bottom sm:modal-middle">
    
  <div class="modal-box w-11/12 max-w-3xl h-auto" >

  <!-- top -->
  <!-- alamat -->
    <div class="w-full h-auto p-0 overflow-y-auto flex-col flex">

    <div class="flex items-center gap-3 p-3">
        <svg viewBox="0 0 8.4666669 8.4666669" id="svg8" class="w-7 h-7" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:cc="http://creativecommons.org/ns#" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape" xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#" xmlns:sodipodi="http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd" xmlns:svg="http://www.w3.org/2000/svg" fill="#e95858" stroke="#e95858"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <defs id="defs2"></defs> <g id="layer1" transform="translate(0,-288.53332)"> <path d="m 4.2324219,288.79688 c -1.6042437,0 -2.9101556,1.30591 -2.9101563,2.91015 -10e-7,2.82277 2.7460938,4.96875 2.7460938,4.96875 a 0.26460978,0.26460978 0 0 0 0.3300781,0 c 0,0 2.7460996,-2.14598 2.7460937,-4.96875 -3.4e-6,-1.60424 -1.3078657,-2.91015 -2.9121093,-2.91015 z m 0,0.52929 c 1.3182605,0 2.3828097,1.0626 2.3828125,2.38086 4.8e-6,2.30926 -2.0910618,4.13374 -2.3808594,4.38086 -0.2884142,-0.24588 -2.3828134,-2.0707 -2.3828125,-4.38086 5e-7,-1.31826 1.0625988,-2.38086 2.3808594,-2.38086 z" id="path929" style="color:#b31414;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;font-variant-ligatures:normal;font-variant-position:normal;font-variant-caps:normal;font-variant-numeric:normal;font-variant-alternates:normal;font-feature-settings:normal;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#b31414;letter-spacing:normal;word-spacing:normal;text-transform:none;writing-mode:lr-tb;direction:ltr;text-orientation:mixed;dominant-baseline:auto;baseline-shift:baseline;text-anchor:start;white-space:normal;shape-padding:0;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#b31414;solid-opacity:1;vector-effect:none;fill:#b31414;fill-opacity:1;fill-rule:nonzero;stroke:none;stroke-width:0.52916664;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;paint-order:stroke fill markers;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate"></path> <path d="m 4.2324219,290.38477 c -0.7274912,0 -1.3222633,0.59477 -1.3222657,1.32226 -4.5e-6,0.7275 0.5947697,1.32422 1.3222657,1.32422 0.727496,0 1.3242233,-0.59672 1.3242187,-1.32422 -2.3e-6,-0.72749 -0.5967275,-1.32226 -1.3242187,-1.32226 z m 0,0.52929 c 0.4415089,0 0.7949204,0.35146 0.7949219,0.79297 2.7e-6,0.44151 -0.35341,0.79492 -0.7949219,0.79492 -0.441512,0 -0.7929715,-0.35341 -0.7929688,-0.79492 1.4e-6,-0.44151 0.3514598,-0.79297 0.7929688,-0.79297 z" id="circle931" style="color:#b31414;font-style:normal;font-variant:normal;font-weight:normal;font-stretch:normal;font-size:medium;line-height:normal;font-family:sans-serif;font-variant-ligatures:normal;font-variant-position:normal;font-variant-caps:normal;font-variant-numeric:normal;font-variant-alternates:normal;font-feature-settings:normal;text-indent:0;text-align:start;text-decoration:none;text-decoration-line:none;text-decoration-style:solid;text-decoration-color:#b31414;letter-spacing:normal;word-spacing:normal;text-transform:none;writing-mode:lr-tb;direction:ltr;text-orientation:mixed;dominant-baseline:auto;baseline-shift:baseline;text-anchor:start;white-space:normal;shape-padding:0;clip-rule:nonzero;display:inline;overflow:visible;visibility:visible;opacity:1;isolation:auto;mix-blend-mode:normal;color-interpolation:sRGB;color-interpolation-filters:linearRGB;solid-color:#b31414;solid-opacity:1;vector-effect:none;fill:#b31414;fill-opacity:1;fill-rule:nonzero;stroke:none;stroke-width:0.52916664;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:4;stroke-dasharray:none;stroke-dashoffset:0;stroke-opacity:1;paint-order:stroke fill markers;color-rendering:auto;image-rendering:auto;shape-rendering:auto;text-rendering:auto;enable-background:accumulate"></path> </g> </g></svg>
        <div class="font-medium text-black dark:text-slate-300">
            <div> <b>Alamat Pengiriman</b></div>
        </div>
    </div>
    <div class="flex items-center gap-3 ">
            <div class="font-medium text-black">
                <div class="text-gray-600 dark:text-gray-300 mx-[55px]">{{$user->fullname}}, {{$user->phone}}</div>
                <div class="text-gray-600 dark:text-gray-300 mx-[55px]">{{$user->address}}</div>
            </div>  
        </div>

        <form method="dialog">
            <button class="btn btn-sm btn-circle btn-ghost absolute text-black dark:text-white right-6 top-6">✕</button>
        </form>

    <div class="mt-2 p-3">
        <hr/>
    </div>
    
    
    
    </div>
    <div class="flex-1 p-3">
            <!--nama toko -->
        <div class="flex items-center gap-4 mb-3">
            <svg fill="#000000" class="w-7 h-7" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M6,20 L6,14.5 C6,13.6715729 6.67157288,13 7.5,13 L10.5,13 C11.3284271,13 12,13.6715729 12,14.5 L12,20 L18.5,20 C19.3284271,20 20,19.3284271 20,18.5 L20,10.5 L21,10.5 L21,18.5 C21,19.8807119 19.8807119,21 18.5,21 L5.5,21 C4.11928813,21 3,19.8807119 3,18.5 L3,10.5 L4,10.5 L4,18.5 C4,19.3284271 4.67157288,20 5.5,20 L6,20 Z M7,20 L11,20 L11,14.5 C11,14.2238576 10.7761424,14 10.5,14 L7.5,14 C7.22385763,14 7,14.2238576 7,14.5 L7,20 Z M15,14.5 L15,16.5 C15,16.7761424 15.2238576,17 15.5,17 L16.5,17 C16.7761424,17 17,16.7761424 17,16.5 L17,14.5 C17,14.2238576 16.7761424,14 16.5,14 L15.5,14 C15.2238576,14 15,14.2238576 15,14.5 Z M14,14.5 C14,13.6715729 14.6715729,13 15.5,13 L16.5,13 C17.3284271,13 18,13.6715729 18,14.5 L18,16.5 C18,17.3284271 17.3284271,18 16.5,18 L15.5,18 C14.6715729,18 14,17.3284271 14,16.5 L14,14.5 Z M6,11 L3.5,11 C2.67157288,11 2,10.3284271 2,9.5 L2,8.6925824 C2,8.50175326 2.0364128,8.3126768 2.10728496,8.13549639 L4.03576165,3.31430466 C4.11169333,3.12447547 4.29554771,3 4.5,3 L19.5,3 C19.7044523,3 19.8883067,3.12447547 19.9642383,3.31430466 L21.892715,8.13549639 C21.9635872,8.3126768 22,8.50175326 22,8.6925824 L22,9.5 C22,10.3284271 21.3284271,11 20.5,11 L18,11 C17.6158228,11 17.2653782,10.8555732 17,10.6180533 C16.7346218,10.8555732 16.3841772,11 16,11 L13,11 C12.6158228,11 12.2653782,10.8555732 12,10.6180533 C11.7346218,10.8555732 11.3841772,11 11,11 L8,11 C7.61582278,11 7.26537825,10.8555732 7,10.6180533 C6.73462175,10.8555732 6.38417722,11 6,11 Z M4.83851648,4 L3.03576165,8.50688707 C3.0121376,8.5659472 3,8.62897269 3,8.6925824 L3,9.5 C3,9.77614237 3.22385763,10 3.5,10 L6,10 C6.27614237,10 6.5,9.77614237 6.5,9.5 L6.5,8.5 C6.5,8.22385763 6.72385763,8 7,8 C7.27614237,8 7.5,8.22385763 7.5,8.5 L7.5,9.5 C7.5,9.77614237 7.72385763,10 8,10 L11,10 C11.2761424,10 11.5,9.77614237 11.5,9.5 L11.5,8.5 C11.5,8.22385763 11.7238576,8 12,8 C12.2761424,8 12.5,8.22385763 12.5,8.5 L12.5,9.5 C12.5,9.77614237 12.7238576,10 13,10 L16,10 C16.2761424,10 16.5,9.77614237 16.5,9.5 L16.5,8.5 C16.5,8.22385763 16.7238576,8 17,8 C17.2761424,8 17.5,8.22385763 17.5,8.5 L17.5,9.5 C17.5,9.77614237 17.7238576,10 18,10 L20.5,10 C20.7761424,10 21,9.77614237 21,9.5 L21,8.6925824 C21,8.62897269 20.9878624,8.5659472 20.9642383,8.50688707 L19.1614835,4 L4.83851648,4 Z"></path> </g></svg>
            <div class="font-medium text-black dark:text-slate-300">
                <div> <b>Stemanika Olshop</b></div>
            </div>
        </div>

        <div class="flex items-center gap-4 ">
            <div class="font-medium text-red-700 dark:text-slate-400 flex flex-wrap w-full justify-center gap-4" id="WAAA">

            </div>
            
        </div>
        
    <div class=" mt-6 mb-3">
        <hr/>
    </div>
        <form action="{{ route('order.add') }}" method="post">
          @csrf
    <!-- payment -->
    <div class="flex items-center gap-4 mb-3">
    <svg viewBox="0 0 24 24" class="w-7 h-7" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M12 16H13C13.6667 16 15 15.6 15 14C15 12.4 13.6667 12 13 12H11C10.3333 12 9 11.6 9 10C9 8.4 10.3333 8 11 8H12M12 16H9M12 16V18M15 8H12M12 8V6M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="#f9d10b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
            <div class="font-medium text-black dark:text-slate-300">
                <div> <b>Metode Pembayaran</b></div>
                
            </div>
            
                    
            <div></div>
         
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div>
                <div class="flex items-center">
                    <input id="country-option-1" required type="radio" name="provider" value="DANA" class="w-5 h-5 border-gray-300 focus:ring-2 focus:ring-blue-300 dark:focus:ring-blue-600 dark:focus:bg-blue-600 dark:bg-gray-700 dark:border-gray-600" >
                    <label for="country-option-1" class="block ms-2  text-sm font-medium text-gray-900 dark:text-gray-300">
                    <svg viewBox="0 0 48 48" id="a" xmlns="http://www.w3.org/2000/svg" fill="#000000" class="w-7 h-7" stroke="#000000" stroke-width="3.12"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><defs><style>.b{fill:none;stroke:#1b0bf4;stroke-linecap:round;stroke-linejoin:round;}</style></defs><path class="b" d="m35.5,17.8121c-7.6667-5.4453-15.3334,5.4453-23,0v12.3757c7.6666,5.4453,15.3333-5.4453,23,0v-12.3757Z"></path><circle class="b" cx="24" cy="24" r="21.5"></circle></g></svg>
                    </label>
                </div>
            </div>
            <div><p>Dana</p></div>
            <div>
                <div class="flex items-center">
                    <input id="country-option-2" required type="radio" name="provider" value="OVO" class="w-5 h-5 border-gray-300 focus:ring-2 focus:ring-blue-300 dark:focus:ring-blue-600 dark:focus:bg-blue-600 dark:bg-gray-700 dark:border-gray-600" >
                    <label for="country-option-2" class="block ms-2  text-sm font-medium text-gray-900 dark:text-gray-300">
                    <svg viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg" class="w-9 h-9" fill="none"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><circle cx="96" cy="96" r="74" stroke="#60007a" stroke-width="12"></circle><circle cx="96" cy="96" r="54" stroke="#60007a" stroke-width="12"></circle></g></svg>
                    </label>
                </div>
            </div>
            <div><p>OVO</p></div>
            <div>
                <div class="flex items-center">
                    <input id="country-option-3" required type="radio" name="provider" value="COD" class="w-5 h-5 border-gray-300 focus:ring-2 focus:ring-blue-300 dark:focus:ring-blue-600 dark:focus:bg-blue-600 dark:bg-gray-700 dark:border-gray-600" >
                    <label for="country-option-3" class="block ms-2  text-sm font-medium text-gray-900 dark:text-gray-300">
                    <svg fill="#097401" version="1.1" class="w-7 h-7" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 428.007 428.007" xml:space="preserve" stroke="#097401"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <path d="M416.004,100.007c-6.628,0-12,5.372-12,12v267.996c0,2.168-1.832,4-4,4h-372c-2.168,0-4-1.832-4-4v-264 c0-6.628-5.372-12-12-12s-12,5.372-12,12v264c0,15.436,12.56,28,28,28h372c15.44,0,28-12.56,28-28V112.007 C428.004,105.379,422.632,100.007,416.004,100.007z"></path> </g> </g> <g> <g> <path d="M364.004,304.003h-52c-4.42,0-8,3.584-8,8c0,4.416,3.58,8,8,8h52c4.416,0,8-3.584,8-8 C372.004,307.587,368.42,304.003,364.004,304.003z"></path> </g> </g> <g> <g> <path d="M364.004,272.003h-52c-4.42,0-8,3.584-8,8c0,4.416,3.58,8,8,8h52c4.416,0,8-3.584,8-8 C372.004,275.587,368.42,272.003,364.004,272.003z"></path> </g> </g> <g> <g> <path d="M280.004,272.003h-32c-4.42,0-8,3.584-8,8c0,4.416,3.58,8,8,8h32c4.416,0,8-3.584,8-8 C288.004,275.587,284.42,272.003,280.004,272.003z"></path> </g> </g> <g> <g> <path d="M364.004,336.003h-92c-4.42,0-8,3.584-8,8c0,4.416,3.58,8,8,8h92c4.416,0,8-3.584,8-8 C372.004,339.587,368.42,336.003,364.004,336.003z"></path> </g> </g> <g> <g> <path d="M172.004,272.003h-108c-4.42,0-8,3.584-8,8v64c0,4.416,3.58,8,8,8h108c4.416,0,8-3.58,8-8v-64 C180.004,275.587,176.42,272.003,172.004,272.003z M164.004,336.003h-92v-48h92V336.003z"></path> </g> </g> <g> <g> <path d="M427.244,107.807l-27.096-72.512c-3.312-8.86-12.58-15.292-22.04-15.292H50.236c-9.524,0-18.776,6.504-22,15.464 L0.712,111.939c-2.244,6.236,0.992,13.112,7.228,15.356c1.344,0.48,2.716,0.712,4.064,0.712c4.916,0,9.528-3.048,11.288-7.94 l27.356-76.004c0.028-0.02,0.056-0.044,0.084-0.06h326.916c0.06,0.036,0.128,0.08,0.184,0.128l26.932,72.076 c2.32,6.208,9.228,9.364,15.44,7.04C426.412,120.927,429.564,114.015,427.244,107.807z"></path> </g> </g> <g> <g> <rect x="8.004" y="108.003" width="404" height="16"></rect> </g> </g> <g> <g> <path d="M232.004,28.003h-40c-8.836,0-16,7.164-16,16v144c0,13.232,10.768,24,24,24h24c13.232,0,24-10.768,24-24v-144 C248.004,35.167,240.84,28.003,232.004,28.003z M232.004,188.003c0,4.416-3.584,8-8,8h-24c-4.42,0-8-3.584-8-8v-144h40V188.003z"></path> </g> </g> </g></svg>
                    </label>
                </div>
            </div>
            <div><p>COD</p></div>
       
            
        </div>


    <div class=" mt-5 mb-3">
        <hr/>
    </div>

    <div class="flex items-center gap-3 mb-3">
        <svg viewBox="0 -0.5 25 25" class="w-7 h-7" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 10V16C5.5 18.2091 7.29086 20 9.5 20H15.5C17.7091 20 19.5 18.2091 19.5 16V10C19.5 7.79086 17.7091 6 15.5 6H9.5C7.29086 6 5.5 7.79086 5.5 10Z" stroke="#538000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M13.75 7C13.75 7.41421 14.0858 7.75 14.5 7.75C14.9142 7.75 15.25 7.41421 15.25 7H13.75ZM15.25 4C15.25 3.58579 14.9142 3.25 14.5 3.25C14.0858 3.25 13.75 3.58579 13.75 4H15.25ZM9.75 7C9.75 7.41421 10.0858 7.75 10.5 7.75C10.9142 7.75 11.25 7.41421 11.25 7H9.75ZM11.25 4C11.25 3.58579 10.9142 3.25 10.5 3.25C10.0858 3.25 9.75 3.58579 9.75 4H11.25ZM15.5 10.75C15.9142 10.75 16.25 10.4142 16.25 10C16.25 9.58579 15.9142 9.25 15.5 9.25V10.75ZM9.5 9.25C9.08579 9.25 8.75 9.58579 8.75 10C8.75 10.4142 9.08579 10.75 9.5 10.75V9.25ZM15.5 13.75C15.9142 13.75 16.25 13.4142 16.25 13C16.25 12.5858 15.9142 12.25 15.5 12.25V13.75ZM9.5 12.25C9.08579 12.25 8.75 12.5858 8.75 13C8.75 13.4142 9.08579 13.75 9.5 13.75V12.25ZM12.5 16.75C12.9142 16.75 13.25 16.4142 13.25 16C13.25 15.5858 12.9142 15.25 12.5 15.25V16.75ZM9.5 15.25C9.08579 15.25 8.75 15.5858 8.75 16C8.75 16.4142 9.08579 16.75 9.5 16.75V15.25ZM15.25 7V4H13.75V7H15.25ZM11.25 7V4H9.75V7H11.25ZM15.5 9.25H9.5V10.75H15.5V9.25ZM15.5 12.25H9.5V13.75H15.5V12.25ZM12.5 15.25H9.5V16.75H12.5V15.25Z" fill="#538000"></path> </g></svg>
        <div class="font-medium text-black dark:text-slate-300">
            <div> <b>Rincian Pembayaran</b></div>
        </div>
    </div>
    <div class="flex items-center gap-[80px] grid-cols-6">
        
            <div class="font-medium text-black dark:text-slate-200">
                
                <div class="text-gray-600 dark:text-gray-300">Subtotal produk</div>
                <div class="text-gray-600 dark:text-gray-300">Subtotal pengiriman</div>
                <div class="text-gray-600 dark:text-gray-300"><b>Total Pembayaran</b></div>
            </div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <input type="hidden" name="variant_ids" id="variantForm" />
            <input type="hidden" name="total" id="totalForm" />
            <input type="hidden" name="quantities" id="quantityForm" />
            <input type="hidden" name="shipping_price" value="15000" />
            <input type="hidden" name="subtotals" id="subtotalForm" />
            <input type="hidden" name="user_id" value="{{session('id')}}" />
            <!--  -->
            <div class="font-medium text-black dark:text-slate-300">
                
                <div class="text-gray-600 dark:text-gray-300" id="productSubtotal">Rp</div>
                <div class="text-gray-600 dark:text-gray-300">Rp 15.000</div>
                <div class="text-gray-600 dark:text-gray-300" id="TOTAL"><b>Rp</b></div>
            </div>
            
        </div>
   

    </div>

    <div class="  p-3">
        <hr/>
    </div>
          <div class="w-full">
          <input type="text" placeholder="Tambah komentar..." name="comment" className="input input-bordered w-full" />
          </div>
          <div class="  p-3">
        <hr/>
    </div>
        <!-- bottom -->
    <!-- input text -->
    <div class="w-full h-auto mb-1">
    <div class="flex items-center gap-[85px] p-3 grid-cols-4">
        
        <div class="font-medium text-black dark:text-slate-300">
            <div><b>Total Pembayaran</b></div>
            <div class="text-red-600 dark:text-cyan-300" id="TOTAL2">Rp.</div>
        </div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        
        <div><button type="submit" name="" class="btn btn-error btn wide dark:text-red-400 hover:dark:text-black">Check out</button></div>
    </div>
        </form>
    </div>
    
   

  </div>
</dialog>

    </div>
    <!-- MID -->
    <div class="flex-1 ">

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

<div class="text-3xl mt-10 mb-5"><b>Keranjang Belanja Anda</b></div>



 
<div class="relative overflow-x-auto mt-8 z-[1]">
    <table class="w-full h-[400px] text-l text-left rtl:text-right text-gray-500 dark:text-gray-300">
        <thead class="text-l text-gray-700 dark:text-gray-300 uppercase border-b dark:bg-gray-800">
            <tr>
                <th scope="col" class="px-16 py-3">
                    Image
                </th>
                <th scope="col" class="px-6 py-3">
                    Name
                </th>
                <th scope="col" class="px-6 py-3">
                    Quantity
                </th>
                <th scope="col" class="px-6 py-3">
                    Subtotal
                </th>
                <th scope="col" class="px-6 py-3">

                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cart as $carts)

            <tr class=" bg-white border-b dark:bg-gray-800 dark:border-gray-700 ">
                @foreach ($product->where('id',$carts->product_id) as $productz)
                @foreach ($variants->where('variant_id',$carts->variant_id) as $var)
                <td class="p-4">
                    <img src="{{ asset('/storage/image/'.$var->image) }}" class="w-16 md:w-32 max-w-full max-h-full" alt="Apple Watch">
                </td>
                <td class="px-6 py-4 text-gray-900 dark:text-white">
                    <p id="product{{$var->variant_id}}" class="font-semibold text-2xl">{{ $productz->name }}</p>
                    
                    <p class="text-sm font-light" id="name{{$var->variant_id}}">Ukuran: {{ $var->name }}</p>
                    <p class="text-sm font-light" id="sku{{$var->variant_id}}">SKU: {{$var->sku}}</p>
                    <p class="text-sm font-light" id="price{{$var->variant_id}}">Harga: Rp {{number_format($var->price, 0, ',', '.')}}</p>
                    <p class="text-sm font-light" id="stok{{$var->variant_id}}">Stok: {{$var->stok}}</p>
                    
                    
                </td>
                @endforeach
                @endforeach
                <td class="px-6 py-4">
                    <div class="flex items-center">
                      @foreach($variants->where('variant_id',$carts->variant_id) as $var)
                        <button id="minus{{ $var->variant_id }}" class="BLABLABUTTON inline-flex items-center justify-center p-1 me-3 text-sm font-medium h-6 w-6 text-gray-500 bg-white border border-gray-300 rounded-full focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700" type="button">
                            <span class="sr-only">Quantity button</span>
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 2">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h16"/>
                            </svg>
                        </button>
                        
                        <div>
                            <input type="text" autocomplete="off" disabled name="quantity" value="{{ $carts->quantity }}" id="quantity{{ $var->variant_id }}" class="QUANTITY bg-gray-50 w-14 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block px-2.5 py-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="1" required />
                        </div>
                        
                        <button id="plus{{ $var->variant_id }}" class="PLUSBUTTON inline-flex items-center justify-center h-6 w-6 p-1 ms-3 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-full focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700" type="button">
                            <span class="sr-only">Quantity button</span>
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 1v16M1 9h16"/>
                            </svg>
                        </button>
                        @endforeach
                    </div>
                </td>
                @foreach($variants->where('variant_id',$carts->variant_id) as $var)
                <td class="px-6 py-4 font-semibold text-red-700 dark:text-cyan-200" id="subtotal{{ $var->variant_id }}">
                  
                    Rp {{number_format($var->price * $carts->quantity, 0, ',', '.')}}
                </td>
                
                <td>
                  <!-- <button class="btn btn-ghost btn-circle">
                    <svg class="h-6 w-6" viewBox="0 -2 32 32" xmlns="http://www.w3.org/2000/svg" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Lager_102" data-name="Lager 102" transform="translate(-3)"> <path id="Path_100" data-name="Path 100" d="M26,4c2.757,0,5,2.692,5,6,0,6.308-7.637,11.425-12,13.6C14.632,21.422,7,16.307,7,10c0-3.308,2.243-6,5-6a5.033,5.033,0,0,1,3.765,2.353l1.618,1.772a2,2,0,0,0,3.234,0l1.618-1.772A5.033,5.033,0,0,1,26,4m0-4a8.961,8.961,0,0,0-7,4,8.961,8.961,0,0,0-7-4C7.029,0,3,4.477,3,10,3,21.438,19,28,19,28s16-6.562,16-18c0-5.523-4.029-10-9-10Z" fill="#040405"></path> </g> </g></svg>
                  </button> -->
                  <form class="inline" action="{{ route('cart.delete') }}" method="post">
                    @csrf
                    <input type="hidden" name="url" value="{{ URL::current() }}">
                    <input type="hidden" name="cart_id" value="{{ $carts->id }}" />
                    <button class="btn btn-ghost btn-circle text-white" type="submit">
                      <svg  class="h-8 w-8" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M18 6L17.1991 18.0129C17.129 19.065 17.0939 19.5911 16.8667 19.99C16.6666 20.3412 16.3648 20.6235 16.0011 20.7998C15.588 21 15.0607 21 14.0062 21H9.99377C8.93927 21 8.41202 21 7.99889 20.7998C7.63517 20.6235 7.33339 20.3412 7.13332 19.99C6.90607 19.5911 6.871 19.065 6.80086 18.0129L6 6M4 6H20M16 6L15.7294 5.18807C15.4671 4.40125 15.3359 4.00784 15.0927 3.71698C14.8779 3.46013 14.6021 3.26132 14.2905 3.13878C13.9376 3 13.523 3 12.6936 3H11.3064C10.477 3 10.0624 3 9.70951 3.13878C9.39792 3.26132 9.12208 3.46013 8.90729 3.71698C8.66405 4.00784 8.53292 4.40125 8.27064 5.18807L8 6M14 10V17M10 10V17" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                    </button>
                  </form>
                  <input type="checkbox" checked autocomplete="off" class="checkbox checkbox-lg SELECT" id="select{{$var->variant_id}}" name="select{{$var->variant_id}}" value="{{$var->variant_id}}" />
                </td>
                @endforeach
            </tr>
            @endforeach
           
        </tbody>
    </table>
</div>

<!-- rekom -->

<div class="text-3xl mt-10 mb-10 text-center"><b>Kesempatan terakhir untuk membeli</b></div>
<!-- product col (rekomendasi) -->
    <div class="grid md:grid-cols-4  grid-cols-2 gap-4">
      @foreach($productRandom as $random)        
        <div>
             <!-- product -->
    <a href="{{ route( 'show', $random->id )}}">
              <div class="max-w-sm dark:bg-gray-800 dark:border-gray-800 bg-white border border-white rounded-lg h-full" data-popover-target="popover-description-two" data-popover-placement="bottom-end" >

        <img class="rounded-t-lg avatar aspect-square w-full" src="{{ asset('/storage/image/'.$random->image) }}" alt="" />

    <div class="p-5">
        
            <h5 class="mb-1 text-left text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{$random->name}}</h5>
            @foreach ($categoryRandom->where('category_id',$random->category_id) as $categoryName)
        <p class="mb-5 text-left font-normal text-gray-700 dark:text-gray-400">{{$categoryName->category}}</p>
        @endforeach

        <h5 class="mb-5 text-left text-xl font-bold tracking-tight text-red-900 dark:text-cyan-200">Rp. {{number_format($variantRandom->where('product_id', $random->id)->min('price'), 0, ',', '.')}} - {{number_format($variantRandom->where('product_id', $random->id)->max('price'), 0, ',', '.')}} </h5>
<div class="flex items-center mb-3">
@if (round(number_format($ratingsRandom->where('product_id', $random->id)->avg('stars'),2)) == 1)
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 ms-1 text-gray-300 dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 ms-1 text-gray-300 dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 ms-1 text-gray-300 dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 ms-1 text-gray-300 dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    @elseif (round(number_format($ratingsRandom->where('product_id', $random->id)->avg('stars'),2)) == 2)
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 ms-1 text-gray-300 dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 ms-1 text-gray-300 dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 ms-1 text-gray-300 dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    @elseif (round(number_format($ratingsRandom->where('product_id', $random->id)->avg('stars'),2)) == 3)
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 ms-1 text-gray-300 dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 ms-1 text-gray-300 dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    @elseif (round(number_format($ratingsRandom->where('product_id', $random->id)->avg('stars'),2)) == 4)
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 ms-1 text-gray-300 dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    @elseif (round(number_format($ratingsRandom->where('product_id', $random->id)->avg('stars'),2)) == 5)
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    <svg class="w-4 h-4 text-yellow-300 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 20">
                                      <path d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                    </svg>
                                    @endif
</div>
<p class="text-sm">{{number_format($ratingsRandom->where('product_id', $random->id)->avg('stars'),1)}} out of 5 ({{$ratingsRandom->where('product_id', $random->id)->count()}} ratings)</p>
<table cellpadding="5px" class="mt-5" >
    <thead>
        <tr>
            <th>
            <button class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            </button>
            </th>
            <th>
            <button>
            <svg class="h-6 w-6" viewBox="0 -2 32 32" xmlns="http://www.w3.org/2000/svg" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="Lager_102" data-name="Lager 102" transform="translate(-3)"> <path id="Path_100" data-name="Path 100" d="M26,4c2.757,0,5,2.692,5,6,0,6.308-7.637,11.425-12,13.6C14.632,21.422,7,16.307,7,10c0-3.308,2.243-6,5-6a5.033,5.033,0,0,1,3.765,2.353l1.618,1.772a2,2,0,0,0,3.234,0l1.618-1.772A5.033,5.033,0,0,1,26,4m0-4a8.961,8.961,0,0,0-7,4,8.961,8.961,0,0,0-7-4C7.029,0,3,4.477,3,10,3,21.438,19,28,19,28s16-6.562,16-18c0-5.523-4.029-10-9-10Z" fill="#040405"></path> </g> </g></svg>
            </button>
            </th>
        </tr>
    </thead>
</table>

    </div>
</div>
</a>

        </div>
        @endforeach
    </div>


<div class="divider mb-8"></div> 


    </div>

    

    <!-- RIGHT -->
    <div class="w-20"></div>
</div>
<div>
<!-- footer -->
<footer class="footer md:w-full w-[80vh] p-10 bg-base-200 text-base-content ">
  <nav>
    <header class="footer-title">Services</header> 
    <a class="link link-hover">Branding</a>
    <a class="link link-hover">Design</a>
    <a class="link link-hover">Marketing</a>
    <a class="link link-hover">Advertisement</a>
  </nav> 
  <nav>
    <header class="footer-title">Company</header> 
    <a class="link link-hover">About us</a>
    <a class="link link-hover">Contact</a>
    <a class="link link-hover">Jobs</a>
    <a class="link link-hover">Press kit</a>
  </nav> 
  <nav>
    <header class="footer-title">Legal</header> 
    <a class="link link-hover">Terms of use</a>
    <a class="link link-hover">Privacy policy</a>
    <a class="link link-hover">Cookie policy</a>
  </nav>
</footer> 
<footer class="footer px-10 py-4 border-t bg-base-200 t md:w-full w-[80vh] text-base-content border-base-300">
  <aside class="items-center grid-flow-col">
    <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" class="fill-current"><path d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path></svg>
    <p>Stemanika Olshop <br/>Providing reliable tech since 1992</p>
  </aside> 
  <nav class="md:place-self-center md:justify-self-end">
    <div class="grid grid-flow-col gap-4">
      <a><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path></svg></a>
      <a><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"></path></svg></a>
      <a><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="fill-current"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path></svg></a>
    </div>
  </nav>
</footer>
</div>
<script>
const blablabutton = document.querySelectorAll('.BLABLABUTTON');
const plusbutton = document.querySelectorAll('.PLUSBUTTON');

const varIds = [];

for (const btnMin of blablabutton) {
  varIds.push(btnMin.id.slice(5));
  btnMin.addEventListener('click', Minus);
}
for (const btnPlus of plusbutton) {
  btnPlus.addEventListener('click', Plus);
}

function Minus(e) {
  for (var i = 0; i <= varIds.length - 1; i++) {
    const bruh = "#quantity" + varIds[i];
    const bruh2 = "#price" + varIds[i];
    const bruh3 = "#subtotal" + varIds[i];
    if (this.id.slice(5) == varIds[i] && document.querySelector(bruh).value != '0') {
      document.querySelector(bruh).value--;
      const price = Number(document.querySelector(bruh2).innerText.slice(10).replaceAll('.',''));
      const subtotal = price * document.querySelector(bruh).value
      //bentar gw sholat dulu ya
      document.querySelector(bruh3).innerText = "Rp " + subtotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
  }
}
function Plus(e) {
  for (var i = 0; i <= varIds.length - 1; i++) {
    const bruh = "#quantity" + varIds[i];
    const bruh2 = "#price" + varIds[i];
    const bruh3 = "#subtotal" + varIds[i];
    const stok = Number(document.querySelector("#stok" + varIds[i]).innerText.slice(6))
    if (this.id.slice(4) == varIds[i] && document.querySelector(bruh).value < stok) {
      document.querySelector(bruh).value++;
      const price = Number(document.querySelector(bruh2).innerText.slice(10).replaceAll('.',''));
      const subtotal = price * document.querySelector(bruh).value
      //bentar gw sholat dulu ya
      document.querySelector(bruh3).innerText = "Rp " + subtotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
  }
}

const checkoutButton = document.querySelector("#checkoutButton");
checkoutButton.addEventListener('click', () => {
  const wa = document.querySelector("#WAAA");
    while (wa.hasChildNodes()) {
        wa.removeChild(wa.firstChild);
      }
      var subtotals = 0;
      var variantForm = "";
      var quantityForm = "";
      var subtotalForm = "";
  for (var i = 0; i <= varIds.length - 1; i++) {
    
    if (document.querySelector("#select" + varIds[i]).checked) {
      variantForm += varIds[i] + ".";
      console.log(varIds[i]);
      const wow = document.createElement('div');
      wow.classList.add('text-black', 'dark:text-white', 'bg-slate-200', 'dark:bg-slate-800', 'rounded-lg', 'p-4', 'flex', 'flex-col', 'gap-2');
      wow.setAttribute("id","list" + varIds[i]);
      const subtotal = document.querySelector("#subtotal" + varIds[i]).innerText;
      const realSubtotal = Number(subtotal.slice(3).replaceAll('.',''));
      const quantity = document.querySelector("#quantity" + varIds[i]).value;
      quantityForm += quantity + ".";
      const sku = document.querySelector("#sku" + varIds[i]).innerText.slice(5);
      const name = document.querySelector("#product" + varIds[i]).innerText;
      const variantName = document.querySelector("#name" + varIds[i]).innerText.slice(8);
      const list = ["Ukuran: " + variantName, "SKU: " + sku, "Quantity: " + quantity, "Subtotal: " + subtotal];
      // document.querySelector("#TOTAL")
      subtotals += realSubtotal;
      subtotalForm += realSubtotal + ".";
      console.log(list);
      wa.appendChild(wow);
      const product = document.createElement('p');
      product.classList.add("font-bold", "text-xl");
      product.innerText = name;
      document.querySelector("#list" + varIds[i]).appendChild(product);
      for (var j = 0; j <= list.length - 1; j++) {
        const huhuhaha = document.createElement('p');
        console.log(list[j]);
        huhuhaha.innerText = list[j];
        document.querySelector("#list" + varIds[i]).appendChild(huhuhaha);
      }
      console.log("wa");
      
      
      
    }
  }
  document.querySelector("#subtotalForm").value = subtotalForm;
  document.querySelector("#quantityForm").value = quantityForm;
  document.querySelector("#variantForm").value = variantForm;
  document.querySelector("#productSubtotal").innerText = "Rp " + subtotals.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  total = subtotals + 15000;
  document.querySelector("#totalForm").value = total;
  document.querySelector("#TOTAL").innerText = "Rp " + total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  document.querySelector("#TOTAL2").innerText = "Rp " + total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
});


</script>

</body>
</html>