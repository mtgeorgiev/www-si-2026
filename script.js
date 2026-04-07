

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


document.getElementById('login-form').addEventListener('submit', event => {

    event.preventDefault();

    fetch('./data.php')
        .then(response => response.json())
        .then(user => {
            // let nameElement = document.createTextNode(name);
            document.getElementById('login-name').textContent = `${user.firstName} ${user.lastName}`;
            // event.target.parentElement.appendChild(nameElement);
        });
});