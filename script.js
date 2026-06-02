

function f1(a, b) {
    return a + b;
}


const myElement = document.getElementsByTagName('misho')[0];

let linkText = document.createTextNode('Линк към АБВ.БГ');

let link = document.createElement('a');

link.appendChild(linkText);

link.setAttribute('href', 'http://abv.bg');

let linkContainer = document.createElement('span');

linkContainer.appendChild(link);

myElement.appendChild(linkContainer);



let texts = {
    'en': {
        'link_to_abv': 'Link to ABV.BG',
        'logout_button': 'Logout',
        'invalid_credentials': 'Invalid email or password.',
    },
    'bg': {
        'link_to_abv': 'Линк към АБВ.БГ',
        'logout_button': 'Изход',
        'invalid_credentials': 'Невалиден имейл или парола.',
    }
};

let userLanguage = localStorage.getItem('language') || 'en';
/*

element.innerHTML += `<span><a href="http://abv.bg">${texts[userLanguage]['link_to_abv']}</a></span>`;

document.getElementById('logout-button').textContent = texts[userLanguage]['logout_button'];
*/

// delete
// myElement.removeChild(linkContainer);

class User {
    constructor(name, age) {
        this.name = name;
        this.age = age;
    }

    greet() {
        return 'Hi, I am ' + this.name;
  }
}

let user1 = new User('Petar', 30);
console.log(user1.greet());

const sessionControl = {
    login: event => {
        event.preventDefault();

        let loginData = new FormData(event.target);
        
        fetch('./session.php', {
                'method': 'POST',
                'body': loginData,
            })
            .then(response => {
                console.log(response);
                return response.json();
            })
            //.then(response => response.json()) -> same thing but way shorter
            .then(response => {
                if (response.success) {
                    let helloText = `Здравей, ${response.username}!`;
                    document.getElementsByTagName('misho')[0].textContent = helloText;
                    document.querySelectorAll('.session-control.logged-in').forEach(el => el.style.display = 'block');
                    document.querySelectorAll('.session-control.not-logged-in').forEach(el => el.style.display = 'none');
                } else {
                    alert(texts[userLanguage][response.message_code]);
                    // alert('Грешно потребителско име или парола!');
                }
            });
    },
    logout: () => {
        fetch('./session.php', {
            'method': 'DELETE',
        })
        .then(response => response.json())
        .then(response => {
            if (response.success) {
                document.location.reload();
            }
        });
    },
    register: event => {
        event.preventDefault();

        let userData = new FormData(event.target);

        fetch('./user.php',{
            method: 'POST',
            body: userData
        })
            .then(r => r.json())
            .then(r => {
                console.log(r);
            });
    },
};

// register event listeners
document.getElementById('login-form').addEventListener('submit', sessionControl.login);
document.getElementById('logout-button').addEventListener('click', sessionControl.logout);
document.getElementById('register-form').addEventListener('submit', sessionControl.register);

fetch('./session.php')
    .then(response => response.json())
    .then(response => {
        if (response.logged_in) {
            document.querySelectorAll('.session-control.logged-in').forEach(el => el.style.display = 'block');
            document.querySelectorAll('.session-control.not-logged-in').forEach(el => el.style.display = 'none');
        } else {
            document.querySelectorAll('.session-control.logged-in').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.session-control.not-logged-in').forEach(el => el.style.display = 'block');
        }
    });


