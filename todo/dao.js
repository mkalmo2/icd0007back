
const baseUrl = 'https://enos.itcollege.ee/~makalm/icd0007/todo/api.php';

export default class ItemDao {

    async getAllItems() {
        const url = baseUrl + '?cmd=find-items'

        return (await fetch(url)).json();
    }

    addItem(item) {
        const url = baseUrl + '?cmd=add-item';

        return fetch(url, {
            method: 'POST',
            headers: { "Content-type": "application/json" },
            body: JSON.stringify(item)
        });
    }

    deleteItem(id) {
        let url = baseUrl + '?cmd=delete-item&id=' + id;

        return fetch(url, {
            method: 'POST'
        });
    }

    markAsDone(id) {
        let url = baseUrl + '?cmd=mark-as-done&id=' + id;

        return fetch(url, {
            method: 'POST'
        });
    }
}


