<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixonHub Coffee - Artisan Coffee & Community Gathering Place</title>
    <meta name="description" content="PixonHub Coffee is your neighborhood's favorite coffee destination, serving freshly roasted beans, handcrafted beverages, and creating a warm community atmosphere. Click here to continue exploring our story, specialty drinks, and cozy environment where coffee lovers gather daily.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .main-container-px847 {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c1810;
        }

        .header-section-kx92m {
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%);
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-wrapper-qz73k {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-brand-rt84j {
            font-size: 2rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }

        .navigation-menu-lp39x {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-item-bv61s {
            color: white;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .nav-link-item-bv61s:hover {
            color: #FFE4B5;
        }

        .hero-banner-wy45n {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.pexels.com/photos/302899/pexels-photo-302899.jpeg') center/cover;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .hero-content-zm18k {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-df92v {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-subtitle-kj47q {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-mx83r {
            background: #CD853F;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-mx83r:hover {
            background: #A0522D;
            transform: translateY(-2px);
        }

        .content-section-base-nq74w {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .section-title-hg85p {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #8B4513;
        }

        .about-grid-container-vx29k {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            margin-bottom: 4rem;
        }

        .about-text-block-sw67j {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-image-wrapper-tz41m {
            text-align: center;
        }

        .about-image-wrapper-tz41m img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .services-grid-layout-pk58n {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .service-card-item-qr73x {
            background: #F5F5DC;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .service-card-item-qr73x:hover {
            transform: translateY(-5px);
        }

        .service-icon-bg94m {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .service-title-jk26w {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #8B4513;
        }

        .history-timeline-container-lx48q {
            background: #FFF8DC;
            padding: 3rem;
            border-radius: 20px;
            margin: 3rem 0;
        }

        .timeline-item-yr83k {
            display: flex;
            margin-bottom: 2rem;
            align-items: flex-start;
        }

        .timeline-year-badge-nz67m {
            background: #8B4513;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            margin-right: 2rem;
            min-width: 80px;
            text-align: center;
        }

        .timeline-content-block-wq39j {
            flex: 1;
            font-size: 1.1rem;
        }

        .reviews-section-container-bm74k {
            background: linear-gradient(135deg, #DEB887 0%, #F5DEB3 100%);
            padding: 4rem 2rem;
            margin: 3rem 0;
            border-radius: 20px;
        }

        .review-grid-layout-tx52n {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .review-card-element-kp86v {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }

        .review-stars-display-fj43q {
            color: #FFD700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .review-text-content-zx91m {
            font-style: italic;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .reviewer-name-label-hs64p {
            font-weight: bold;
            color: #8B4513;
        }

        .specialty-drinks-section-qw78k {
            background: #F0F8FF;
            padding: 3rem;
            border-radius: 20px;
            margin: 3rem 0;
        }

        .drinks-grid-container-mv35j {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .drink-item-card-bn82w {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid #8B4513;
        }

        .drink-name-title-rx47k {
            font-size: 1.3rem;
            font-weight: bold;
            color: #8B4513;
            margin-bottom: 0.5rem;
        }

        .community-events-wrapper-ly69n {
            background: #E6E6FA;
            padding: 3rem;
            border-radius: 20px;
            margin: 3rem 0;
        }

        .events-list-container-pk54m {
            display: grid;
            gap: 1.5rem;
        }

        .event-item-block-tz73q {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            border-left: 5px solid #9370DB;
        }

        .event-date-badge-wx28k {
            background: #9370DB;
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 15px;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .sustainability-section-bg47n {
            background: #F0FFF0;
            padding: 3rem;
            border-radius: 20px;
            margin: 3rem 0;
        }

        .sustainability-grid-jx92m {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
            align-items: center;
        }

        .footer-section-container-qz85k {
            background: #2F4F4F;
            color: white;
            padding: 3rem 2rem 2rem;
        }

        .footer-content-wrapper-mv73j {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section-block-kx46n {
            margin-bottom: 2rem;
        }

        .footer-title-heading-lp82w {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #F0E68C;
        }

        .footer-link-item-bv59q {
            color: #B0C4DE;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }

        .footer-link-item-bv59q:hover {
            color: white;
        }

        .phone-link-clickable-rx37k {
            color: #98FB98;
            text-decoration: none;
            font-weight: bold;
        }

        .phone-link-clickable-rx37k:hover {
            color: #90EE90;
        }

        .footer-bottom-bar-wy64m {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #4F6F6F;
            margin-top: 2rem;
            color: #B0C4DE;
        }

        .modal-overlay-bg-kj83n {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content-container-px74q {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 80%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-close-button-zx91k {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .modal-close-button-zx91k:hover {
            color: black;
        }

        .continue-link-button-mq58j {
            background: #228B22;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 1rem 0;
            transition: background 0.3s ease;
        }

        .continue-link-button-mq58j:hover {
            background: #32CD32;
        }

        .image-gallery-section-ht92k {
            margin: 3rem 0;
            text-align: center;
        }

        .gallery-grid-layout-vx48m {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .gallery-image-item-bn73q {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .gallery-image-item-bn73q img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .gallery-image-item-bn73q:hover img {
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .navigation-menu-lp39x {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-df92v {
                font-size: 2.5rem;
            }
            
            .about-grid-container-vx29k {
                grid-template-columns: 1fr;
            }
            
            .sustainability-grid-jx92m {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="main-container-px847">
    <header class="header-section-kx92m">
        <nav class="nav-wrapper-qz73k">
            <a href="#home" class="logo-brand-rt84j">PixonHub Coffee</a>
            <ul class="navigation-menu-lp39x">
                <li><a href="#about" class="nav-link-item-bv61s">About Us</a></li>
                <li><a href="#services" class="nav-link-item-bv61s">Services</a></li>
                <li><a href="#history" class="nav-link-item-bv61s">Our Story</a></li>
                <li><a href="#drinks" class="nav-link-item-bv61s">Specialty Drinks</a></li>
                <li><a href="#events" class="nav-link-item-bv61s">Community Events</a></li>
                <li><a href="#sustainability" class="nav-link-item-bv61s">Sustainability</a></li>
                <li><a href="#gallery" class="nav-link-item-bv61s">Gallery</a></li>
                <li><a href="#reviews" class="nav-link-item-bv61s">Reviews</a></li>
            </ul>
        </nav>
    </header>

    <section id="home" class="hero-banner-wy45n">
        <div class="hero-content-zm18k">
            <h1 class="hero-title-df92v">Welcome to PixonHub Coffee</h1>
            <p class="hero-subtitle-kj47q">Where every cup tells a story and community comes together over exceptional coffee</p>
            <a href="#about" class="cta-button-mx83r">Discover Our Journey</a>
        </div>
    </section>

    <section id="about" class="content-section-base-nq74w">
        <h2 class="section-title-hg85p">About PixonHub Coffee</h2>
        <div class="about-grid-container-vx29k">
            <div class="about-text-block-sw67j">
                <p>At PixonHub Coffee, we believe that great coffee is more than just a beverage – it's a catalyst for connection, creativity, and community. Our carefully curated selection of beans comes from sustainable farms around the world, each chosen for its unique flavor profile and ethical sourcing practices.</p>
                
                <p>Our skilled baristas are passionate artisans who take pride in crafting each cup with precision and care. From the moment you step through our doors, you'll experience the warm atmosphere that has made us a beloved gathering place for coffee enthusiasts, students, professionals, and neighbors alike.</p>
                
                <a href="#services" class="continue-link-button-mq58j">Click here to continue exploring our services</a>
                
                <p>We're committed to creating an inclusive space where everyone feels welcome to work, relax, catch up with friends, or simply enjoy a moment of tranquility with their favorite brew. Our comfortable seating areas, reliable WiFi, and thoughtfully designed interior make PixonHub Coffee the perfect destination for any occasion.</p>
            </div>
            <div class="about-image-wrapper-tz41m">
                <img src="https://images.pexels.com/photos/1307698/pexels-photo-1307698.jpeg" alt="PixonHub Coffee Interior" width="400" height="300">
            </div>
        </div>
    </section>

    <section id="services" class="content-section-base-nq74w">
        <h2 class="section-title-hg85p">Our Services</h2>
        <div class="services-grid-layout-pk58n">
            <div class="service-card-item-qr73x">
                <div class="service-icon-bg94m">☕</div>
                <h3 class="service-title-jk26w">Artisan Coffee</h3>
                <p>Expertly crafted espresso drinks, pour-overs, and cold brews using freshly roasted beans from around the world. Our baristas are trained in multiple brewing methods to bring out the best in every bean.</p>
            </div>
            <div class="service-card-item-qr73x">
                <div class="service-icon-bg94m">🥐</div>
                <h3 class="service-title-jk26w">Fresh Pastries</h3>
                <p>Daily selection of freshly baked croissants, muffins, scones, and seasonal treats made by local bakers. Perfect companions to your morning coffee or afternoon pick-me-up.</p>
            </div>
            <div class="service-card-item-qr73x">
                <div class="service-icon-bg94m">📚</div>
                <h3 class="service-title-jk26w">Study Space</h3>
                <p>Comfortable seating areas with reliable WiFi, plenty of outlets, and a quiet atmosphere perfect for studying, working, or reading. Our study-friendly environment welcomes students and remote workers.</p>
            </div>
            <div class="service-card-item-qr73x">
                <div class="service-icon-bg94m">🎵</div>
                <h3 class="service-title-jk26w">Live Music</h3>
                <p>Regular acoustic performances by local musicians create a vibrant cultural atmosphere. Check our events calendar for upcoming shows and open mic nights that showcase community talent.</p>
            </div>
        </div>
    </section>

    <section id="history" class="content-section-base-nq74w">
        <h2 class="section-title-hg85p">Our Story</h2>
        <div class="history-timeline-container-lx48q">
            <div class="timeline-item-yr83k">
                <div class="timeline-year-badge-nz67m">2018</div>
                <div class="timeline-content-block-wq39j">
                    <strong>The Beginning:</strong> PixonHub Coffee started as a dream in a small garage, where founder Maria Rodriguez began roasting beans for friends and family. Her passion for exceptional coffee and community building laid the foundation for what would become our beloved coffee shop.
                </div>
            </div>
            <div class="timeline-item-yr83k">
                <div class="timeline-year-badge-nz67m">2019</div>
                <div class="timeline-content-block-wq39j">
                    <strong>First Location:</strong> We opened our doors in the heart of downtown, transforming a historic building into a warm, welcoming space. The original exposed brick walls and vintage fixtures created the perfect atmosphere for our coffee community to flourish.
                </div>
            </div>
            <div class="timeline-item-yr83k">
                <div class="timeline-year-badge-nz67m">2020</div>
                <div class="timeline-content-block-wq39j">
                    <strong>Community Support:</strong> During challenging times, our community rallied around us. We adapted by offering contactless pickup, delivery services, and virtual coffee tastings, strengthening our bonds with customers who became like family.
                </div>
            </div>
            <div class="timeline-item-yr83k">
                <div class="timeline-year-badge-nz67m">2021</div>
                <div class="timeline-content-block-wq39j">
                    <strong>Expansion & Innovation:</strong> We expanded our space to include a roastery, allowing customers to witness the bean-to-cup journey. Our commitment to sustainability led us to implement composting programs and partner with eco-conscious suppliers.
                </div>
            </div>
            <div class="timeline-item-yr83k">
                <div class="timeline-year-badge-nz67m">2023</div>
                <div class="timeline-content-block-wq39j">
                    <strong>Recognition & Growth:</strong> PixonHub Coffee was voted "Best Local Coffee Shop" by the community for the second consecutive year. We launched our coffee subscription service and began hosting monthly cupping sessions for coffee enthusiasts.
                </div>
            </div>
        </div>
        <a href="#drinks" class="continue-link-button-mq58j">Click here to continue to our specialty drinks</a>
    </section>

    <section id="drinks" class="content-section-base-nq74w">
        <div class="specialty-drinks-section-qw78k">
            <h2 class="section-title-hg85p">Specialty Drinks</h2>
            <div class="drinks-grid-container-mv35j">
                <div class="drink-item-card-bn82w">
                    <h3 class="drink-name-title-rx47k">PixonHub Signature Blend</h3>
                    <p>Our house blend featuring beans from Guatemala and Ethiopia, creating a smooth, full-bodied coffee with notes of chocolate and citrus. Perfect for any time of day.</p>
                </div>
                <div class="drink-item-card-bn82w">
                    <h3 class="drink-name-title-rx47k">Caramel Cloud Latte</h3>
                    <p>Espresso combined with steamed milk, house-made caramel syrup, and topped with our signature cloud foam. A sweet treat that's become a customer favorite.</p>
                </div>
                <div class="drink-item-card-bn82w">
                    <h3 class="drink-name-title-rx47k">Cold Brew Concentrate</h3>
                    <p>Slow-steeped for 18 hours, our cold brew offers a smooth, less acidic coffee experience. Served over ice or mixed with your choice of milk and flavoring.</p>
                </div>
                <div class="drink-item-card-bn82w">
                    <h3 class="drink-name-title-rx47k">Seasonal Spice Mocha</h3>
                    <p>Rich espresso blended with Belgian chocolate and seasonal spices, topped with whipped cream. Our rotating seasonal flavors keep this drink exciting year-round.</p>
                </div>
                <div class="drink-item-card-bn82w">
                    <h3 class="drink-name-title-rx47k">Matcha Green Tea Latte</h3>
                    <p>Ceremonial grade matcha powder whisked with steamed milk, creating a creamy, antioxidant-rich beverage. Available hot or iced with various milk alternatives.</p>
                </div>
                <div class="drink-item-card-bn82w">
                    <h3 class="drink-name-title-rx47k">Nitro Coffee</h3>
                    <p>Our cold brew infused with nitrogen for a creamy, smooth texture and cascading effect. Served straight from the tap for the ultimate coffee experience.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="events" class="content-section-base-nq74w">
        <div class="community-events-wrapper-ly69n">
            <h2 class="section-title-hg85p">Community Events</h2>
            <div class="events-list-container-pk54m">
                <div class="event-item-block-tz73q">
                    <span class="event-date-badge-wx28k">Every Tuesday</span>
                    <h3>Coffee Cupping Sessions</h3>
                    <p>Join our weekly coffee cupping sessions where you'll learn to identify different flavor notes, understand coffee origins, and develop your palate. Perfect for beginners and coffee enthusiasts alike. Sessions start at 7 PM and include guided tastings of three different single-origin coffees.</p>
                </div>
                <div class="event-item-block-tz73q">
                    <span class="event-date-badge-wx28k">Friday Evenings</span>
                    <h3>Acoustic Music Nights</h3>
                    <p>Local musicians take the stage every Friday evening, creating an intimate atmosphere perfect for unwinding after a long week. From folk to jazz, our acoustic nights showcase the incredible talent in our community. Shows begin at 8 PM with no cover charge.</p>
                </div>
                <div class="event-item-block-tz73q">
                    <span class="event-date-badge-wx28k">Monthly</span>
                    <h3>Latte Art Workshops</h3>
                    <p>Learn the art of creating beautiful designs in your coffee foam. Our experienced baristas teach techniques for hearts, rosettas, and more complex patterns. Workshops include hands-on practice and take-home tips for perfecting your skills.</p>
                </div>
                <div class="event-item-block-tz73q">
                    <span class="event-date-badge-wx28k">Weekends</span>
                    <h3>Community Board Game Sessions</h3>
                    <p>Bring friends or make new ones during our weekend board game sessions. We provide a selection of games ranging from strategy to party games, creating a fun, social atmosphere perfect for all ages and skill levels.</p>
                </div>
            </div>
            <a href="#sustainability" class="continue-link-button-mq58j">Click here to continue learning about our sustainability efforts</a>
        </div>
    </section>

    <section id="sustainability" class="content-section-base-nq74w">
        <div class="sustainability-section-bg47n">
            <h2 class="section-title-hg85p">Sustainability Commitment</h2>
            <div class="sustainability-grid-jx92m">
                <div>
                    <img src="https://images.pexels.com/photos/4022090/pexels-photo-4022090.jpeg" alt="Sustainable Coffee Farming" width="300" height="200" style="border-radius: 10px; width: 100%;">
                </div>
                <div>
                    <p>At PixonHub Coffee, environmental responsibility is at the core of our operations. We source our beans exclusively from farms that practice sustainable agriculture, ensuring fair wages for farmers while protecting the ecosystems where our coffee grows.</p>
                    
                    <p>Our commitment extends beyond sourcing. We use compostable cups and lids, offer discounts for customers who bring reusable cups, and have implemented a comprehensive recycling program. Our coffee grounds are donated to local community gardens, giving them a second life as nutrient-rich compost.</p>
                    
                    <p>We've also invested in energy-efficient equipment and LED lighting throughout our space. Our partnership with local suppliers reduces transportation emissions, and we continuously seek new ways to minimize our environmental footprint while maintaining the quality our customers expect.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="content-section-base-nq74w">
        <div class="image-gallery-section-ht92k">
            <h2 class="section-title-hg85p">Gallery</h2>
            <p>Take a visual journey through PixonHub Coffee - from our carefully crafted drinks to the warm atmosphere that makes us special.</p>
            <div class="gallery-grid-layout-vx48m">
                <div class="gallery-image-item-bn73q">
                    <img src="https://images.pexels.com/photos/1833769/pexels-photo-1833769.jpeg" alt="Barista preparing coffee" width="200" height="200">
                </div>
                <div class="gallery-image-item-bn73q">
                    <img src="https://images.pexels.com/photos/2074130/pexels-photo-2074130.jpeg" alt="Coffee beans roasting" width="200" height="200">
                </div>
                <div class="gallery-image-item-bn73q">
                    <img src="https://images.pexels.com/photos/1251175/pexels-photo-1251175.jpeg" alt="Latte art creation" width="200" height="200">
                </div>
                <div class="gallery-image-item-bn73q">
                    <img src="https://images.pexels.com/photos/1797103/pexels-photo-1797103.jpeg" alt="Coffee shop interior" width="200" height="200">
                </div>
                <div class="gallery-image-item-bn73q">
                    <img src="https://images.pexels.com/photos/1458671/pexels-photo-1458671.jpeg" alt="Fresh pastries display" width="200" height="200">
                </div>
                <div class="gallery-image-item-bn73q">
                    <img src="https://images.pexels.com/photos/2074132/pexels-photo-2074132.jpeg" alt="Coffee equipment" width="200" height="200">
                </div>
            </div>
            <a href="#reviews" class="continue-link-button-mq58j">Click here to continue reading customer reviews</a>
        </div>
    </section>

    <section id="reviews" class="content-section-base-nq74w">
        <div class="reviews-section-container-bm74k">
                        <h2 class="section-title-hg85p">Customer Reviews</h2>
            <div class="review-grid-layout-tx52n">
                <div class="review-card-element-kp86v">
                    <div class="review-stars-display-fj43q">★★★★★</div>
                    <p class="review-text-content-zx91m">"PixonHub Coffee has become my daily ritual. The baristas know my order by heart, and the atmosphere is perfect for getting work done. Their Ethiopian single-origin is absolutely incredible - you can taste the care that goes into every cup."</p>
                    <div class="reviewer-name-label-hs64p">- Sarah Mitchell, Freelance Writer</div>
                </div>
                <div class="review-card-element-kp86v">
                    <div class="review-stars-display-fj43q">★★★★★</div>
                    <p class="review-text-content-zx91m">"I've been coming here for two years, and the quality never disappoints. The staff is incredibly knowledgeable about their coffee, and they've helped me discover flavors I never knew existed. Plus, their sustainability efforts make me feel good about supporting them."</p>
                    <div class="reviewer-name-label-hs64p">- Marcus Johnson, Software Developer</div>
                </div>
                <div class="review-card-element-kp86v">
                    <div class="review-stars-display-fj43q">★★★★★</div>
                    <p class="review-text-content-zx91m">"The Friday night acoustic sessions are magical. Great music, amazing coffee, and a community feel that's hard to find these days. My friends and I make it a weekly tradition. The caramel cloud latte is my absolute favorite!"</p>
                    <div class="reviewer-name-label-hs64p">- Emily Rodriguez, Teacher</div>
                </div>
                <div class="review-card-element-kp86v">
                    <div class="review-stars-display-fj43q">★★★★★</div>
                    <p class="review-text-content-zx91m">"As a coffee enthusiast, I'm pretty picky about my brew. PixonHub exceeds expectations every time. Their cupping sessions taught me so much about coffee appreciation, and now I can't imagine getting my coffee anywhere else."</p>
                    <div class="reviewer-name-label-hs64p">- David Chen, Marketing Manager</div>
                </div>
                <div class="review-card-element-kp86v">
                    <div class="review-stars-display-fj43q">★★★★★</div>
                    <p class="review-text-content-zx91m">"The perfect study spot! Reliable WiFi, comfortable seating, and the best coffee in town. I've written three research papers here, and the environment really helps me focus. The staff is always friendly and never rushes you."</p>
                    <div class="reviewer-name-label-hs64p">- Jessica Park, Graduate Student</div>
                </div>
                <div class="review-card-element-kp86v">
                    <div class="review-stars-display-fj43q">★★★★★</div>
                    <p class="review-text-content-zx91m">"PixonHub Coffee feels like a second home. The community events bring people together in such a genuine way. I've made lasting friendships through their board game nights and music events. Oh, and their nitro coffee is phenomenal!"</p>
                    <div class="reviewer-name-label-hs64p">- Robert Thompson, Local Artist</div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-section-container-qz85k">
        <div class="footer-content-wrapper-mv73j">
            <div class="footer-section-block-kx46n">
                <h3 class="footer-title-heading-lp82w">Contact Information</h3>
                <p>📍 428 Maple Street, Downtown District</p>
                <p>📧 hello@pixonhubcoffee.com</p>
                <p>📞 <a href="tel:+15551234567" class="phone-link-clickable-rx37k">(555) 123-4567</a></p>
                <p>🕒 Monday-Friday: 6:00 AM - 9:00 PM</p>
                <p>🕒 Saturday-Sunday: 7:00 AM - 10:00 PM</p>
            </div>
            <div class="footer-section-block-kx46n">
                <h3 class="footer-title-heading-lp82w">Quick Links</h3>
                <a href="#about" class="footer-link-item-bv59q">About Us</a>
                <a href="#services" class="footer-link-item-bv59q">Our Services</a>
                <a href="#drinks" class="footer-link-item-bv59q">Specialty Drinks</a>
                <a href="#events" class="footer-link-item-bv59q">Events Calendar</a>
                <a href="#sustainability" class="footer-link-item-bv59q">Sustainability</a>
            </div>
            <div class="footer-section-block-kx46n">
                <h3 class="footer-title-heading-lp82w">Community</h3>
                <a href="#reviews" class="footer-link-item-bv59q">Customer Reviews</a>
                <a href="#gallery" class="footer-link-item-bv59q">Photo Gallery</a>
                <a href="#history" class="footer-link-item-bv59q">Our Story</a>
                <a href="javascript:void(0)" onclick="openModal('newsletter-modal')" class="footer-link-item-bv59q">Newsletter Signup</a>
            </div>
            <div class="footer-section-block-kx46n">
                <h3 class="footer-title-heading-lp82w">Legal</h3>
                <a href="javascript:void(0)" onclick="openModal('privacy-modal')" class="footer-link-item-bv59q">Privacy Policy</a>
                <a href="javascript:void(0)" onclick="openModal('terms-modal')" class="footer-link-item-bv59q">Terms of Service</a>
                <p style="margin-top: 1rem; font-size: 0.9rem;">Business License: #BC-2019-0847</p>
                <p style="font-size: 0.9rem;">Health Permit: #HP-2023-1156</p>
            </div>
        </div>
        <div class="footer-bottom-bar-wy64m">
            <p>© 2024 PixonHub Coffee. All rights reserved. Crafted with passion for our community.</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-bg-kj83n">
        <div class="modal-content-container-px74q">
            <span class="modal-close-button-zx91k" onclick="closeModal('privacy-modal')">×</span>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>At PixonHub Coffee, we collect information you provide directly to us, such as when you create an account, make a purchase, sign up for our newsletter, or contact us for support. This may include your name, email address, phone number, and payment information.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to provide, maintain, and improve our services, process transactions, send you technical notices and support messages, and communicate with you about products, services, and events.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy. We may share your information with trusted service providers who assist us in operating our business.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>Your Rights</h3>
            <p>You have the right to access, update, or delete your personal information. You may also opt out of receiving promotional communications from us by following the instructions in those messages.</p>
            
            <h3>Contact Us</h3>
            <p>If you have any questions about this Privacy Policy, please contact us at privacy@pixonhubcoffee.com or call <a href="tel:+15551234567" class="phone-link-clickable-rx37k">(555) 123-4567</a>.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-bg-kj83n">
        <div class="modal-content-container-px74q">
            <span class="modal-close-button-zx91k" onclick="closeModal('terms-modal')">×</span>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using PixonHub Coffee's services, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.</p>
            
            <h3>Use License</h3>
            <p>Permission is granted to temporarily access our premises and services for personal, non-commercial transitory viewing only. This is the grant of a license, not a transfer of title, and under this license you may not modify or copy the materials or use the materials for any commercial purpose.</p>
            
            <h3>Disclaimer</h3>
            <p>The materials on PixonHub Coffee's premises and website are provided on an 'as is' basis. PixonHub Coffee makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties including without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.</p>
            
            <h3>Limitations</h3>
            <p>In no event shall PixonHub Coffee or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use our services, even if PixonHub Coffee or an authorized representative has been notified orally or in writing of the possibility of such damage.</p>
            
            <h3>Accuracy of Materials</h3>
            <p>The materials appearing on our website and in our establishment could include technical, typographical, or photographic errors. PixonHub Coffee does not warrant that any of the materials are accurate, complete, or current.</p>
            
            <h3>Links</h3>
            <p>PixonHub Coffee has not reviewed all of the sites linked to our website and is not responsible for the contents of any such linked site. The inclusion of any link does not imply endorsement by PixonHub Coffee of the site.</p>
            
            <h3>Modifications</h3>
            <p>PixonHub Coffee may revise these terms of service at any time without notice. By using this service, you are agreeing to be bound by the then current version of these terms of service.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these Terms of Service, please contact us at legal@pixonhubcoffee.com or call <a href="tel:+15551234567" class="phone-link-clickable-rx37k">(555) 123-4567</a>.</p>
        </div>
    </div>

    <!-- Newsletter Modal -->
    <div id="newsletter-modal" class="modal-overlay-bg-kj83n">
        <div class="modal-content-container-px74q">
            <span class="modal-close-button-zx91k" onclick="closeModal('newsletter-modal')">×</span>
            <h2>Join Our Coffee Community</h2>
            <p>Stay connected with PixonHub Coffee and be the first to know about new blends, upcoming events, and exclusive offers. Our newsletter is sent monthly and contains valuable coffee tips, behind-the-scenes stories, and community highlights.</p>
            
            <form style="margin: 2rem 0;">
                <div style="margin-bottom: 1rem;">
                    <label for="newsletter-name" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Name:</label>
                    <input type="text" id="newsletter-name" name="name" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 5px;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label for="newsletter-email" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Email:</label>
                    <input type="email" id="newsletter-email" name="email" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 5px;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: flex; align-items: center;">
                        <input type="checkbox" style="margin-right: 0.5rem;">
                        I agree to receive promotional emails and understand I can unsubscribe at any time.
                    </label>
                </div>
                <button type="submit" class="cta-button-mx83r">Subscribe to Newsletter</button>
            </form>
            
            <p style="font-size: 0.9rem; color: #666;">We respect your privacy and will never share your information with third parties. You can unsubscribe at any time by clicking the link in our emails.</p>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal-overlay-bg-kj83n');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add some interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to service cards
            const serviceCards = document.querySelectorAll('.service-card-item-qr73x');
            serviceCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Add click tracking for continue buttons
            const continueButtons = document.querySelectorAll('.continue-link-button-mq58j');
            continueButtons.forEach(button => {
                button.addEventListener('click', function() {
                    console.log('Continue button clicked:', this.textContent);
                });
            });
        });
    </script>
</body>
</html>

