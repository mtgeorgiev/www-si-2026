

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

// delete
// myElement.removeChild(linkContainer);

const login = event => {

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
                alert('Грешно потребителско име или парола!');
            }
        });
};

const logout = () => {
    fetch('./session.php', {
        'method': 'DELETE',
    })
    .then(response => response.json())
    .then(response => {
        if (response.success) {
            document.location.reload();
        }
    });
}

const register = event => {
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
}

// register event listeners
document.getElementById('login-form').addEventListener('submit', login);
document.getElementById('logout-button').addEventListener('click', logout);
document.getElementById('register-form').addEventListener('submit', register);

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


