<div class="card home-card mb-4 p-4">
    <style>
        .home-card {
            border: none;
            border-radius: 32px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            box-shadow: 0 14px 38px rgba(251,111,146,0.16);
            transition: all 0.4s ease;
            overflow: hidden;
            position: relative;
        }

        .home-card::before {
            content: "";
            position: absolute;
            top: -45%;
            right: -35%;
            width: 240px;
            height: 240px;
            background: rgba(255, 179, 198, 0.28);
            border-radius: 50%;
            z-index: 0;
        }

        .home-card::after {
            content: "";
            position: absolute;
            bottom: -35%;
            left: -20%;
            width: 180px;
            height: 180px;
            background: rgba(251, 111, 146, 0.12);
            border-radius: 50%;
            z-index: 0;
        }

        .home-card:hover {
            transform: translateY(-10px) scale(1.01);
            box-shadow: 0 24px 55px rgba(251,111,146,0.35);
            background: linear-gradient(135deg, #ffe5ec 0%, #ffc2d1 45%, #FFB3C6 100%);
        }

        .home-card:hover h3,
        .home-card:hover p,
        .home-card:hover .quote-text,
        .home-card:hover .signature {
            color: white !important;
        }

        .profile-img {
            width: 240px;
            height: 240px;
            object-fit: cover;
            object-position: center 15%;
            border-radius: 50%;
            border: 6px solid white;
            box-shadow: 0 12px 28px rgba(251,111,146,0.18);
            transition: all 0.4s ease;
            position: relative;
            z-index: 2;
        }

        .home-card:hover .profile-img {
            transform: scale(1.06);
            box-shadow: 0 18px 35px rgba(251,111,146,0.28);
        }

        .welcome-title {
            color: #d94f74;
            font-weight: 700;
            font-size: 2.3rem;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .home-text {
            font-size: 1.05rem;
            line-height: 1.9;
            color: #6d5c63;
            margin-bottom: 14px;
        }

        .quote-text {
            font-style: italic;
            color: #FB6F92;
            font-size: 1rem;
            margin-top: 18px;
            font-weight: 500;
        }

        .signature {
            font-weight: 600;
            color: #FB6F92;
            margin-top: 18px;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .card-body {
            position: relative;
            z-index: 2;
        }

        @media (max-width: 768px) {
            .profile-img {
                width: 200px;
                height: 200px;
            }

            .welcome-title {
                font-size: 1.9rem;
                text-align: center;
            }

            .home-text,
            .quote-text,
            .signature {
                text-align: center;
            }
        }
    </style>

    <div class="row g-0 align-items-center position-relative" style="z-index:2;">

        <!-- FOTO -->
        <div class="col-md-4 text-center mb-4 mb-md-0">
            <img src="local/Homee.jpeg" alt="My Photo" class="profile-img">
        </div>

        <!-- DESKRIPSI -->
        <div class="col-md-8">
            <div class="card-body px-md-4">

                <h3 class="welcome-title">Welcome to My Beautiful Story 💕</h3>
                <h2 class="quote-text">
                    “Hii Aku Indah Nurul Ayni Hasibuan.”
                </h2>


                <p class="home-text">
                    aku adalah seseorang yang percaya bahwa keindahan hidup hadir dari setiap proses belajar,
                    tumbuh, dan mencintai diri sendiri. Aku menyukai kreativitas, desain, kelembutan,
                    dan hal-hal sederhana yang membawa kebahagiaan.
                </p>

                <p class="home-text">
                    Website ini adalah ruang kecil yang menggambarkan perjalanan, impian,
                    serta cerita indah tentang siapa diriku dan bagaimana aku terus berkembang
                    menjadi versi terbaikku.
                </p>

                <p class="quote-text">
                    “Soft heart, strong mind, beautiful soul.”
                </p>

                <div class="signature">
                    With love, 💗 <br>
                    Your My Sweet Girl Hasian
                </div>

            </div>
        </div>

    </div>
</div>