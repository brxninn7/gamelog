@extends('layouts.main')

@section('title', 'Home')

@section('content')

    <div class="w-[40px] h-[30] bg-white" id="carrossel"></div>

    <div class="cards">
        
        <div class="p-10 flex justify-center" id="popular">

            <div class="" id="popular-content">
                <div class="text-2xl pb-2" id="titulo">
                    <h1>Popular</h1>
                </div>

                <div class="flex gap-[36px]" id="popular-cards">
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card1">
                        <img src="#" alt="">
                    </div>
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card2">
                        <img src="#" alt="">
                    </div>
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card3">
                        <img src="#" alt="">
                    </div>
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card4">
                        <img src="#" alt="">
                    </div>
                </div>
            </div>
        </div>

        <div class="p-10 flex justify-center" id="mostRating">

            <div class="" id="popular-content">
                <div class="text-2xl pb-2" id="titulo">
                    <h1>Most Rated</h1>
                </div>

                <div class="flex gap-[36px]" id="popular-cards">
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card1">
                        <img src="#" alt="">
                    </div>
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card2">
                        <img src="#" alt="">
                    </div>
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card3">
                        <img src="#" alt="">
                    </div>
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card4">
                        <img src="#" alt="">
                    </div>
                </div>
            </div>

        </div>

        <div class="p-10 flex justify-center" id="reviews">

            <div class="" id="popular-content">
                <div class="text-2xl pb-2" id="titulo">
                    <h1>Reviews</h1>
                </div>

                <div class="flex gap-[36px]" id="popular-cards">
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card1">
                        <img src="#" alt="">
                    </div>
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card2">
                        <img src="#" alt="">
                    </div>
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card3">
                        <img src="#" alt="">
                    </div>
                    <div class="bg-white w-[268px] h-[349px]    rounded-xl"   id="card4">
                        <img src="#" alt="">
                    </div>
                </div>
            </div>

        </div>

        <div class="p-10 flex justify-center" id="contact">
            <div id="contact-content">
                <div class="text-2xl pb-2 flex justify-center" id="titulo">
                    <h1>Contact</h1>
                </div>
                <div class="bg-[#2F333C] p-[12px] w-[400px] rounded-lg" id="contact-card">

                    <h1>Name</h1>
                    <input class="w-full flex bg-[#202020] border border-transparent rounded-md placeholder:text-[#888888] text-[15px] focus:border-[#F875AA] mb-4" type="text" name="name" id="name" placeholder="Name...">

                    <h1>Email</h1>
                    <input class="w-full flex bg-[#202020] border border-transparent rounded-md placeholder:text-[#888888] text-[15px] focus:border-[#F875AA] mb-4" type="email" name="email" id="email" placeholder="Email...">

                    <h1>Message</h1>
                    <textarea class="w-full flex bg-[#202020] border border-transparent rounded-md placeholder:text-[#888888] text-[15px] focus:border-[#F875AA]" name="message" id="message" cols="30" rows="10" placeholder="Message..."></textarea>

                    <button class="bg-[#F875AA] w-full h-[40px] rounded-md text-[15px] mt-4 hover:bg-[#f06a9e] transition-colors">Send</button>
                </div>
            </div>
        </div>
    </div>

@endsection