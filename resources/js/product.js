const textharga = document.querySelector("#harga");
const radio = document.querySelectorAll("#varRadio");
for (const radiozz of radio) {
    radiozz.addEventListener('change', showSelected);
};

function showSelected(e) {
    console.log(e);
    if (this.checked) {
        document.querySelector('#harga').innerText = `You selected ${this.value}`;
    }
};