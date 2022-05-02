import Item from "./Item.js";
import ItemDao from "./ItemDao.js";

const ul = document.getElementById('list');
const button = document.getElementById('button1');
const input = document.getElementById('input1');

render(); // call render function after page is loaded.

button.addEventListener('click', e => {
    addItem(input.value);

    input.value = '';
});

async function addItem(name) {
    await new ItemDao().saveItem(new Item(null, name));

    render();
}

async function deleteItem(id) {
    await new ItemDao().deleteItem(id);

    render();
}

async function render() {

    const items = await new ItemDao().getAllItems();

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
