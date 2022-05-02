
const baseUrl = 'http://localhost:8080/api/api.php';

export default class ItemDao {

    getAllItems() {
        const url = baseUrl + '?cmd=find-items'

        return fetch(url).then(response => response.json());
    }

    saveItem(item) {
        const url = baseUrl + '?cmd=save-item';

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
}


