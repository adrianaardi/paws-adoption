<!DOCTYPE html>
<html>
<head>
    <title>Welcome to PAWS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    @include('partials.navbar')

    <h1 class="display-4 mt-4 text-center">🐾 Welcome to PAWS 🐾</h1>
    <p class="lead text-center">Animal Welfare Management System</p>
    

    <!-- Mission Statement -->
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title text-center">Our Mission</h3>
            <p class="card-text text-center">
                At PAWS, we believe every animal deserves a loving home.
                Our mission is to rescue, rehabilitate, and rehome stray and abandoned animals
                while promoting responsible pet ownership and compassion in our community.
            </p>
        </div>
    </div>
</div>

<!-- Testimonials -->
<div class="container mt-5">
    <h3 class="text-center mb-4">❤️ Adoption Stories</h3>

    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

            <div class="carousel-item active">
                <div class="card shadow-sm p-4">
                    <blockquote class="blockquote text-center">
                        <p>"Adopting Bella was the best decision we've ever made. She brings so much joy to our home!"</p>
                        <footer class="blockquote-footer">Amira, Adopted Bella the Labrador</footer>
                    </blockquote>
                </div>
            </div>

            <div class="carousel-item">
                <div class="card shadow-sm p-4">
                    <blockquote class="blockquote text-center">
                        <p>"Thanks to PAWS, we found our best friend Milo. The process was so smooth!"</p>
                        <footer class="blockquote-footer">Afiq, Adopted Milo the Tabby Cat</footer>
                    </blockquote>
                </div>
            </div>

            <div class="carousel-item">
                <div class="card shadow-sm p-4">
                    <blockquote class="blockquote text-center">
                        <p>"I'm forever grateful to PAWS for rescuing Luna. She's thriving in her new home."</p>
                        <footer class="blockquote-footer">Sarah, Adopted Luna the Husky</footer>
                    </blockquote>
                </div>
            </div>

        </div>

        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Footer -->
<footer class="text-center mt-5 p-4 bg-light border-top">
    <p class="mb-1">© {{ date('Y') }} PAWS Animal Welfare Society</p>
    <p class="mb-1">Contact us: <a href="mailto:info@paws.org.my">info@paws.org.my</a></p>
    <div>
        <a href="https://www.instagram.com/" target="_blank" class="mx-2">Instagram</a> |
        <a href="https://www.facebook.com/" target="_blank" class="mx-2">Facebook</a>
    </div>
</footer>

</body>
</html>
