document.addEventListener('DOMContentLoaded', () => {

    // ==========================================
    // 1. АДАПТИВНЕ БУРГЕР-МЕНЮ ТА ІНТЕРФЕЙС
    // ==========================================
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

    const logoIcon = document.querySelector('.logo-icon');
    if (logoIcon) {
        logoIcon.style.cursor = 'pointer';
        logoIcon.addEventListener('click', () => {
            logoIcon.textContent = logoIcon.textContent === '🍴' ? '🔥' : '🍴';
        });
    }

    // ==========================================
    // 2. НАДІЙНА ВАЛІДАЦІЯ ТА FETCH-ЗАПИТ
    // ==========================================
    const form = document.getElementById('orderForm');

    if (form) {
        // ПЕРШИЙ КРИТИЧНИЙ ФІКС: повністю вимикаємо стандартну валідацію браузера,
        // щоб вона не перезавантажувала сторінку до того, як спрацює наш JS
        form.setAttribute('novalidate', true);

        form.addEventListener('submit', function(e) {
            // ДРУГИЙ КРИТИЧНИЙ ФІКС: залізобетонно зупиняємо відправку форми в першому ж рядку!
            e.preventDefault(); 
            e.stopPropagation();
            
            let isValid = true;
            const requiredInputs = form.querySelectorAll('input[required]');
            const emailInput = document.getElementById('clientEmail');
            
            // Перевірка текстових полів (Ім'я, Email, Телефон)
            requiredInputs.forEach(input => {
                if (!input.value || !input.value.trim()) {
                    input.parentElement.classList.add('error'); // підсвічуємо лінію червоним
                    input.classList.add('error');
                    isValid = false;
                } else {
                    input.parentElement.classList.remove('error');
                    input.classList.remove('error');
                }
            });

            // Перевірка Email регулярним виразом
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailInput && emailInput.value.trim() !== '') {
                if (!emailRegex.test(emailInput.value.trim())) {
                    emailInput.parentElement.classList.add('error');
                    emailInput.classList.add('error');
                    isValid = false;
                }
            }

            // Збір кількості шаурми (захист від порожніх значень через "|| 0")
            const countM = parseInt(document.getElementById('shaurma_M')?.value) || 0;
            const countXL = parseInt(document.getElementById('shaurma_XL')?.value) || 0;
            const countXXL = parseInt(document.getElementById('shaurma_XXL')?.value) || 0;
            const countPepper = parseInt(document.getElementById('shaurma_pepper')?.value) || 0;
            const countVegan = parseInt(document.getElementById('shaurma_vegan')?.value) || 0;

            const totalCount = countM + countXL + countXXL + countPepper + countVegan;

            // Якщо поля заповнені, але шаурми менше 5 — показуємо alert і зупиняємо
            if (isValid && totalCount < 5) {
                alert(`Увага! Доставка здійснюється від 5 одиниць шаурми.\nЗараз у вашому кошику всього: ${totalCount} шт.`);
                isValid = false;
            }

            // Якщо ВСЕ валідно — пакуємо в JSON і шлемо на PHP
            if (isValid) {
                let freeShaurma = Math.floor(totalCount / 10);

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
                    free: freeShaurma
                };

                fetch('subscriptions.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                })
                .then(response => {
                    if (!response.ok) throw new Array('Помилка мережі або сервера');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        // Ооось це довгоочікуване вікно!
                        alert(`🔥 Замовлення успішно прийнято системою «Наминайко»!\n\nКлієнт: ${formData.name}\nВсього шаурми: ${totalCount} шт.\nБезкоштовно по акції: ${freeShaurma} шт.\n\nДоставка по Хмельницькому вже виїхала!`);
                        
                        form.reset(); // очищаємо текстові поля
                        
                        // Скидаємо цифри лічильників назад в 0
                        const counts = form.querySelectorAll('.shaurma-count');
                        counts.forEach(input => input.value = 0);
                    } else {
                        alert('Помилка сервера: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Помилка відправки:', error);
                    alert('Помилка зв\'язку з сервером. Перевірте, чи працює Apache в XAMPP!');
                });
            }
        });
    }
});