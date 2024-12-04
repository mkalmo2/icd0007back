
import { addItemRow } from './gui.js'
import ItemDao from './dao.js'

const listNode = document.getElementById('item-list');
const addButton = document.getElementById('add-button');
const inputBox = document.getElementById('item-name');
const dao = new ItemDao();

inputBox.addEventListener('keyup', async event => {
    if (event.code === 'Enter') {
        await addItem();
    }
});

addButton.addEventListener('click', addItem);

await renderItems();

async function addItem() {
    await dao.addItem({ text: inputBox.value });

    inputBox.value = '';

    await renderItems();
}

async function renderItems() {

    const deleteCallback = async id => {
        await dao.deleteItem(id);
        await renderItems();
    };

    const markDoneCallback = async id => {
        await dao.markAsDone(id);
        await renderItems();
    };

    const items = await dao.getAllItems();

    listNode.replaceChildren();

    for (const item of items) {
        addItemRow(listNode, item, deleteCallback, markDoneCallback);
    }
}
