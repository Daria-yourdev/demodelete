@extends('layout')

@section('content')
<style>
    .slider {
        position: relative;
        max-width: 800px;
        margin: 0 auto 30px;
    }

    .slide {
        width: 100%;
        height: 350px;
        object-fit: cover;
        display: none;
    }

    .slide.active {
        display: block;
        animation: fade 1s;
    }

    @keyframes fade {
        from {
            opacity: 0.4;
        }

        to {
            opacity: 1;
        }
    }

    .slider-btn {
        position: absolute;
        top: 50%;
        transition: translateY(50%);
    }

    .prev {
        left: 10px;
    }

    .next {
        right: 10px;
    }
</style>

<div class="slider">
    <img class="slide active" src="{{ asset('demotest\myshop\public\media\image-1.jpg') }}" alt="">
    <img class="slide" src="{{ asset('demotest\myshop\public\media\image-2.jpg') }}" alt="">
    <img class="slide" src="{{ asset('demotest\myshop\public\media\image-3.jpg') }}" alt="">
    <img class="slide" src="{{ asset('demotest\myshop\public\media\image-4.jpg') }}" alt="">

    <button class="slider-btn prev" onclick="prevSlider()">
        < </button>
            <button class="slider-btn next" onclick="nextSlider()">></button>
</div>

<script>
    let slides = document.querySelectorAll('.slide');
    let i = 0;

    function show(n) {
        slides[i].classList.remove('active');
        i = (n + slides.length) % slides.length;
        slides[i].classList.add('active');
    }

    function prevSlider() {
        show(i - 1);
    }

    function nextSlider() {
        show(i + 1);
    }

    setInterval(nextSlider, 3000);
</script>
@endsection