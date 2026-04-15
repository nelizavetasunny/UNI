// Код для зміни зображення при кліку
const myImage = document.querySelector(".main-logo");

myImage.addEventListener("click", () => {
  const mySrc = myImage.getAttribute("src");
  
  // Перевіряємо поточне джерело зображення
  // Якщо це стандартний логотип, змінюємо на альтернативний (наприклад, Google Photos або інший)
  if (mySrc === "https://www.google.com/images/branding/googlelogo/2x/googlelogo_color_272x92dp.png") {
    myImage.setAttribute("src", "https://upload.wikimedia.org/wikipedia/commons/thumb/5/53/Google_Search_logo.svg/2560px-Google_Search_logo.svg.png");
  } else {
    myImage.setAttribute("src", "https://www.google.com/images/branding/googlelogo/2x/googlelogo_color_272x92dp.png");
  }
});


// Код для персоналізованого привітання

let myButton = document.querySelector('.action-button');
let myHeading = document.querySelector('.user-greeting');

function setUserName() {
  let myName = prompt('Будь ласка, введіть ваше ім\'я.');
  
  if(!myName) {
    // Якщо ім'я не введено, викликаємо функцію знову (або можна залишити ім'я за замовчуванням)
    setUserName();
  } else {
    // Зберігаємо ім'я в локальному сховищі браузера
    localStorage.setItem('name', myName);
    myHeading.innerHTML = 'Google is cool, ' + myName;
  }
}

// Початкова перевірка при завантаженні сторінки
if(!localStorage.getItem('name')) {
  // Якщо імені немає в пам'яті — просимо ввести
  setUserName();
} else {
  // Якщо ім'я вже збережене — дістаємо його та відображаємо
  let storedName = localStorage.getItem('name');
  myHeading.innerHTML = 'Google is cool, ' + storedName;
}

// Обробник події для кнопки "Change user"
myButton.addEventListener("click", () => {
  setUserName();
});