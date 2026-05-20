<?php
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cheffest — Найсмачніша їжа для вас</title>
    <link rel="stylesheet" href="./css/stylesLAB.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>
<body>

    <header class="hero">
        <nav class="navbar">
            <div class="burger-menu" id="burger-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
            
            <ul class="nav-links" id="nav-menu">
                <li><a href="#welcome">Головна</a></li>
                <li><a href="#why-us">Про нас</a></li>
                <li><a href="#menu">Меню</a></li>
                <li><a href="#franchise">Франшиза</a></li>
                <li><a href="#contact">Контакти</a></li>
                <?php if (is_authorized()): ?>
                    <li><a href="admin.php" style="color: #ff7a00; font-weight: bold;">Адмінка</a></li>
                    <li><a href="logout.php" style="color: #ff4444;">Log Out</a></li>
                <?php else: ?>
                    <li><a href="login.php" style="color: #ff7a00;">Log In</a></li>
                <?php endif; ?>
            </ul>
            
            <div class="logo">
                <span class="logo-icon">🍴</span><br>Cheffest
            </div>
        </nav>

        <div class="hero-content" id="welcome">
            <h1>Вітаємо!<br>Ми готуємо найсмачнішу<br>їжу для вас</h1>
            <p>Наші кухарі використовують лише найсвіжіші інгредієнти, щоб ви могли насолодитися справжнім смаком.</p>
            <button class="btn-primary">Замовити онлайн</button>
        </div>
    </header>

    <section class="section why-us" id="why-us">
        <h2 class="section-title">Чому ми найкращі майстри їжі</h2>
        <p class="section-subtitle">Ми поєднуємо традиції та сучасні технології приготування для ідеального результату.</p>
        
        <div class="why-us-flex">
            <div class="why-us-text">
                <p>Якість їжі залежить не тільки від рецепта, а й від душі, яку кухар вкладає в страву. Ми приділяємо увагу кожній деталі.</p>
                <a href="#" class="read-more">Читати більше</a>
            </div>
            <div class="video-box">
                <div class="video-overlay"><button class="play-btn">▶</button></div>
                <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800" alt="Шеф">
            </div>
        </div>
    </section>

    <section class="section menu" id="menu">
        <h2>Найсмачніша шаурма «Наминайко»</h2>
        <p class="section-subtitle">Справжні шедеври за старовинними рецептами гірського народу</p>
        
        <div class="tabs">
            <span class="tab active">Уся шаурма</span>
        </div>

        <div class="swiper menuSwiper" style="padding-bottom: 40px; overflow: hidden;">
            <div class="swiper-wrapper">
                
                <div class="swiper-slide menu-card">
                    <img src="./img/MShaw.png" alt="М шаурма">
                    <h3>Шаурма «М»</h3>
                    <p>Класичний смак за старовинними рецептами гірського народу.</p>
                    <div class="card-footer">
                        <span class="price">90 ₴</span>
                    </div>
                </div>

                <div class="swiper-slide menu-card">
                    <img src="./img/XLShaw.png" alt="XL шаурма">
                    <h3>Шаурма «ХL»</h3>
                    <p>Більша порція відбірного м'яса та оригінального соусу.</p>
                    <div class="card-footer">
                        <span class="price">130 ₴</span>
                    </div>
                </div>

                <div class="swiper-slide menu-card">
                    <img src="./img/XXXLShaw.png" alt="XXL шаурма">
                    <h3>Шаурма «XXL»</h3>
                    <p>Для справжніх горців — максимальний розмір та ситість.</p>
                    <div class="card-footer">
                        <span class="price">170 ₴</span>
                    </div>
                </div>

                <div class="swiper-slide menu-card">
                    <img src="./img/SpicyShaw.png" alt="Перчена шаурма">
                    <h3>Шаурма «Перчена»</h3>
                    <p>Гострий character з додаванням пікантних фірмових спецій.</p>
                    <div class="card-footer">
                        <span class="price">140 ₴</span>
                    </div>
                </div>

                <div class="swiper-slide menu-card">
                    <img src="./img/VeganShaw.png" alt="Веганська шаурма">
                    <h3>Шаурма «Веганська»</h3>
                    <p>Свіжі відбірні овочі та легкий оригінального соус.</p>
                    <div class="card-footer">
                        <span class="price">110 ₴</span>
                    </div>
                </div>

            </div>
            
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <footer class="footer" id="contact">
        <form id="orderForm" class="project-form-container">
        <h3 class="form-main-title">Оформлення доставки</h3>
        <p class="form-main-subtitle">Доставка по Хмельницькому до 30 хв! Мінімальне замовлення від 5 шт. Кожна 10-та шаурма — безкоштовно!</p>

        <div class="form-fields-card">
            <div class="form-section-group">
                <h4 class="form-section-title">Вкажіть кількість:</h4>
                
                <div class="minimal-input-row">
                    <input type="number" class="shaurma-count" id="shaurma_M" min="0" value="0">
                    <label for="shaurma_M">Шаурма «М» <span>*</span></label>
                </div>
                
                <div class="minimal-input-row">
                    <input type="number" class="shaurma-count" id="shaurma_XL" min="0" value="0">
                    <label for="shaurma_XL">Шаурма «ХL» <span>*</span></label>
                </div>
                
                <div class="minimal-input-row">
                    <input type="number" class="shaurma-count" id="shaurma_XXL" min="0" value="0">
                    <label for="shaurma_XXL">Шаурма «XXL» <span>*</span></label>
                </div>
                
                <div class="minimal-input-row">
                    <input type="number" class="shaurma-count" id="shaurma_pepper" min="0" value="0">
                    <label for="shaurma_pepper">Шаурма «Перчена» <span>*</span></label>
                </div>
                
                <div class="minimal-input-row">
                    <input type="number" class="shaurma-count" id="shaurma_vegan" min="0" value="0">
                    <label for="shaurma_vegan">Шаурма «Веганська» <span>*</span></label>
                </div>
            </div>

            <div class="form-section-group">
                <h4 class="form-section-title">Ваші дані:</h4>
                
                <div class="minimal-input-row">
                    <input type="text" id="clientName" required placeholder=" ">
                    <label for="clientName">Ваше ім'я <span>*</span></label>
                </div>
                
                <div class="minimal-input-row">
                    <input type="email" id="clientEmail" required placeholder=" ">
                    <label for="clientEmail">Локація <span>*</span></label>
                </div>
                
                <div class="minimal-input-row">
                    <input type="tel" id="clientPhone" required placeholder=" ">
                    <label for="clientPhone">Телефон <span>*</span></label>
                </div>
            </div>

            <div class="form-submit-zone">
                <button type="submit" id="submitBtn" class="orange-submit-btn">
                    <span>Замовити</span>
                    <svg class="send-icon" viewBox="0 0 24 24" width="18" height="18">
                        <path fill="currentColor" d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                    </svg>
                </button>
            </div>
        </div>
    </form>

        <div class="footer-columns">
            <div class="col">
                <h4>Мережа «Наминайко»</h4>
                <p style="color: var(--text-gray); font-size: 0.9rem;">Найсмачніша шаурма від Ашота за старовинними рецептами гірського народу.</p>
            </div>
            <div class="col">
                <h4>Навігація</h4>
                <a href="#welcome">Головна</a>
                <a href="#why-us">Про нас</a>
                <a href="#menu">Меню</a>
            </div>
            <div class="col">
                <h4>Контакти</h4>
                <a href="#">📍 м. Хмельницький</a>
                <a href="tel:+380680000000">📞 +38 (068) 000-00-00</a>
                <a href="mailto:info@namynayko.ua">✉️ info@namynayko.ua</a>
                <a href="#" style="font-size: 0.85rem; color: #555;">Автоматична система обробки</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Наминайко — Cheffest. Усі права захищені.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        // 1. КОД ДЛЯ БУРГЕРА
        const burger = document.getElementById('burger-toggle');
        const menu = document.getElementById('nav-menu');

        if (burger && menu) {
            burger.addEventListener('click', () => {
                burger.classList.toggle('active');
                menu.classList.toggle('open');
            });

            document.querySelectorAll('.nav-links a').forEach(link => {
                link.addEventListener('click', () => {
                    burger.classList.remove('active');
                    menu.classList.remove('open');
                });
            });
        }

        // 2. ЖОРСТКА ВАЛІДАЦІЯ ТА ВІДПРАВКА ФОРМИ
        const form = document.getElementById('orderForm');

        if (form) {
            form.setAttribute('novalidate', true);

            form.addEventListener('submit', function(e) {
                e.preventDefault(); 
                
                let isValid = true;
                const requiredInputs = form.querySelectorAll('input[required]');
                const emailInput = document.getElementById('clientEmail');
                
                requiredInputs.forEach(input => {
                    if (!input.value || !input.value.trim()) {
                        input.classList.add('error');
                        isValid = false;
                    } else {
                        input.classList.remove('error');
                    }
                });

                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (emailInput && emailInput.value.trim() !== '') {
                    if (!emailRegex.test(emailInput.value.trim())) {
                        emailInput.classList.add('error');
                        isValid = false;
                    }
                }

                const countM = parseInt(document.getElementById('shaurma_M')?.value) || 0;
                const countXL = parseInt(document.getElementById('shaurma_XL')?.value) || 0;
                const countXXL = parseInt(document.getElementById('shaurma_XXL')?.value) || 0;
                const countPepper = parseInt(document.getElementById('shaurma_pepper')?.value) || 0;
                const countVegan = parseInt(document.getElementById('shaurma_vegan')?.value) || 0;

                const totalCount = countM + countXL + countXXL + countPepper + countVegan;

                if (isValid && totalCount < 5) {
                    alert(`Увага! Доставка здійснюється від 5 одиниць шаурми.\nЗараз у вас: ${totalCount} шт.`);
                    isValid = false;
                }

                if (isValid) {
                    let freeShaurma = Math.floor(totalCount / 10);

                    const priceM = countM * 90;
                    const priceXL = countXL * 130;
                    const priceXXL = countXXL * 170;
                    const pricePepper = countPepper * 140;
                    const priceVegan = countVegan * 110;

                    const totalPriceUAH = priceM + priceXL + priceXXL + pricePepper + priceVegan;

                    const formData = {
                        name: document.getElementById('clientName').value.trim(),
                        email: emailInput.value.trim(),
                        phone: document.getElementById('clientPhone').value.trim(),
                        order: { 
                            M: countM, 
                            XL: countXL, 
                            XXL: countXXL, 
                            Pepper: countPepper, 
                            Vegan: countVegan 
                        },
                        total: totalCount,
                        free: freeShaurma,
                        totalCost: totalPriceUAH
                    };

                    fetch('http://localhost/MyProject/subscriptions.php', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json' 
                        },
                        body: JSON.stringify(formData)
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Помилка мережі');
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            alert(`🔥 Замовлення успішно прийнято системою «Наминайко»!\n\nКлієнт: ${formData.name}\nВсього шаурми: ${totalCount} шт.\nЗагальна сума до сплати: ${totalPriceUAH} ₴\n\nДоставка по Хмельницькому вже виїхала!`);
                            form.reset();
                            form.querySelectorAll('.shaurma-count').forEach(inp => inp.value = 0);
                        } else {
                            alert('Помилка сервера: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Сталася помилка при відправці. Перевірте консоль розробника.');
                    });
                }
            });
        }

        // 3. ІНІЦІАЛІЗАЦІЯ СЛАЙДЕРА (Тепер вона запускається окремо і безпомилково)
        const menuSwiper = new Swiper(".menuSwiper", {
            slidesPerView: 1,      // На мобільних показуємо 1 картку
            spaceBetween: 20,      // Відступ між картками
            loop: true,            // Нескінченне гортання
            autoplay: {
                delay: 4000,       // Автоматичне гортання кожні 4 секунди
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,   // Крапочки клікабельні
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,  // На планшетах — 2 картки
                },
                1024: {
                    slidesPerView: 3,  // На комп'ютерах — 3 картки в ряд
                }
            }
        });
    </script>
</body>
</html>