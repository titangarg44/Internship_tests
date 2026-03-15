@extends('layout.default')

@section('content')
    <div class="container flex flex-col md:flex-row flex-wrap my-6 font-bold
    lg:mt-8  text-3xl">
    {{-- Requirement: Display Firstname and Lastname --}}
        <h1 class="text-gray-900 page-title title-font">
            <span class="base" data-ui-id="page-title-wrapper">Hello, {{ $firstname }} {{ $lastname  }}! </span>
        </h1>
        
       <p class="text-lg text-gray-600">You have successfully logged in.</p>

    <div class="mt-8">
        {{-- Requirement: Logout button with data-test attribute --}}
        <a href="{{ url('logout') }}" data-test="logout" class="btn btn-secondary border p-2 px-4 rounded">
            Logout
        </a>
    </div>
</div>
