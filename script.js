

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
        //.then(response => response.json()) -> same thing
        .then(response => {
            if (response.success) {
                let helloText = `Здравей, ${response.username}!`;
                document.getElementsByTagName('misho')[0].textContent = helloText;
                document.getElementById('logout-button').style.display = 'block';
                document.getElementById('login-form').style.display = 'none';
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

document.getElementById('login-form').addEventListener('submit', login);

document.getElementById('logout-button').addEventListener('click', logout);

fetch('./session.php')
    .then(response => response.json())
    .then(response => {
        if (response.logged_in) {
            document.getElementById('logout-button').style.display = 'block';
        } else {
            document.getElementById('login-form').style.display = 'block';
        }
    });


