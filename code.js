import Item from "./Item.js";

const ul = document.getElementById('list');
const button = document.getElementById('button1');
const input = document.getElementById('input1');

let counter = 1;
let items = [new Item(counter++, 'item 1'), new Item(counter++, 'item 2')];

render(); // call render function after page is loaded.

button.addEventListener('click', e => {
    addItem(input.value);

    input.value = '';
});

function addItem(name) {
    items.push(new Item(counter++, name));

    render();
}

function deleteItem(id) {
    items = items.filter(each => each.id !== id);

    render();
}

function render() {

    while (ul.hasChildNodes()) {
        ul.removeChild(ul.lastChild);
    }

    for (const item of items) {
        addLi(item);
    }

}

function addLi(item) {
    const li = document.createElement('li');
    li.innerText = item.text + ' ';
    ul.appendChild(li);

    const b = document.createElement('button');
    b.innerText = 'X';
    b.onclick = function () {
        deleteItem(item.id);
    };
    li.appendChild(b);
}
