@extends('layout')

@section('content')
<h1 class="title">Добро пожаловать в Учи.ру!</h1>
<p class="subtitle">Лучшие онлайн-курсы для детей и взрослых</p>

<!-- СЛАЙДЕР -->

<div class="slider">
    <img class="slide active" src="{{ asset('demotest/myshop/public/media/image-1.jpg') }}" alt="">
    <img class="slide" src="{{ asset('demotest/myshop/public/media/image-2.jpg') }}" alt="">
    <img class="slide" src="{{ asset('demotest/myshop/public/media/image-3.jpg') }}" alt="">
    <img class="slide" src="{{ asset('demotest/myshop/public/media/image-4.jpg') }}" alt="">

    <button class="slider-btn prev" onclick="prevSlide()">
        < </button>
            <button class="slider-btn next" onclick="nextSlide()">></button>
</div>

<a href="{{ route('slider') }}">TO SLIDER</a>

<!-- Карточки курсов -->
<div class="cards">
    <div class="card">
        <h3>Математика</h3>
        <p>Интерактивные занятия для развития логики.</p>
    </div>
    <div class="card">
        <h3>Программирование</h3>
        <p>Учимся писать код с нуля.</p>
    </div>
    <div class="card">
        <h3>Английский язык</h3>
        <p>Говори свободно уже через месяц.</p>
    </div>
</div>

@endsection