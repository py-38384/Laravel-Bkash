<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <style>
        .pay-with-bkash-btn{
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #DB136B;
            color: white;
            padding: 10px;
            text-transform: uppercase;
            font-weight: 700;
        }
    </style>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <a class="pay-with-bkash-btn" href="{{ route('bkash.make_payment') }}">Pay 100TK With Bkash</a>
            </div>
        </div>
    </div>
</x-app-layout>
