@extends('layout')

@section('title', 'Home - Cleopatra')

@section('content')
<div class="container">
    <div class="hero">
        <img src="{{ asset('images/cleopatra-logo.png') }}" alt="Cleopatra" style="max-width: 300px; margin-bottom: 20px;">
        <h1>cleopatra</h1>
        <h3>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</h3>
    </div>

    <!-- Slideshow Gallery -->
    <div class="gallery-slideshow" id="mainSlideshow">
        <img id="slideshowImage" src="{{ asset('images/gallery/1.jpg') }}" alt="Gallery" class="gallery-image">
    </div>

    <!-- Thumbnail Gallery -->
    <div class="gallery-thumbs" id="galleryThumbs">
        @for ($i = 1; $i <= 10; $i++)
            <div class="thumb-item" onclick="changeSlide('{{ asset('images/gallery/' . $i . '.jpg') }}')">
                <img src="{{ asset('images/gallery/' . $i . '.jpg') }}" alt="Gallery {{ $i }}">
            </div>
        @endfor
    </div>

    <!-- Contact Info Section -->
    <div class="info-section">
        <div class="info-block">
            <h4>Address</h4>
            <p>
                Empire State Building<br>
                350 5th Ave<br>
                New York
            </p>
        </div>
        <div class="info-block">
            <h4>Phone</h4>
            <p><a href="tel:+12127363100">+1 212 736 3100</a></p>
            <h4 style="margin-top: 20px;">Email</h4>
            <p><a href="mailto:info@example.com">info@example.com</a></p>
        </div>
    </div>

    <!-- History Section -->
    <div class="history">
        <div class="container">
            <h2>Our history</h2>
            <p>You will find the latest information about us on this page. Our company is constantly evolving and growing. We provide wide range of services. Our mission is to provide best solution that helps everyone. If you want to contact us...</p>
        </div>
    </div>
</div>

<script>
    let currentIndex = 0;
    const images = [
        @for ($i = 1; $i <= 10; $i++)
            '{{ asset('images/gallery/' . $i . '.jpg') }}'{{ $i < 10 ? ',' : '' }}
        @endfor
    ];

    function changeSlide(src) {
        document.getElementById('slideshowImage').src = src;
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % images.length;
        changeSlide(images[currentIndex]);
    }

    setInterval(nextSlide, 3000);
</script>
@endsection