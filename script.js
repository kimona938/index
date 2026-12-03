const pole = document.querySelector('#pole')
const przycisk = document.querySelector('#przycisk')
const licznik = document.querySelector('#licznik')
const niewykonane = document.querySelector('#niewykonane')
const wykonane = document.querySelector('#wykonane')

function policz () {
    const ileNiewykonanych = document.querySelectorAll('#niewykonane li').length
    const ileWykonanych = document.querySelectorAll('#wykonane li').length

    licznik.textContent = 'Wszystkie: ' + (ileNiewykonanych + ileWykonanych) +
        ' | niewykonane: ' + ileNiewykonanych +
        ' | wykonane: ' + ileWykonanych
}

function zapisz () {
    const doZrobienia = document.querySelectorAll('#niewykonane li')
    const zrobione = document.querySelectorAll('#wykonane li')

    localStorage.setItem('iloscNiewykonanych', doZrobienia.length)
    for (let i = 0; i < doZrobienia.length; i++) {
        localStorage.setItem('niewykonane' + i, doZrobienia[i].querySelector('span').textContent)
    }

    localStorage.setItem('iloscWykonanych', zrobione.length)
    for (let i = 0; i < zrobione.length; i++) {
        localStorage.setItem('wykonane' + i, zrobione[i].querySelector('span').textContent)
    }
}

function dodajZadanie (tekst, jestWykonane) {
    const li = document.createElement('li')
    const opis = document.createElement('span')
    const checkbox = document.createElement('input')
    const usun = document.createElement('button')

    checkbox.type = 'checkbox'
    opis.textContent = tekst
    usun.textContent = 'Usuń'

    li.appendChild(checkbox)
    li.appendChild(opis)
    li.appendChild(usun)

    let gotowe = jestWykonane

    function ustaw () {
        checkbox.checked = gotowe
        if (gotowe) {
            li.classList.add('done')
            wykonane.appendChild(li)
        } else {
            li.classList.remove('done')
            niewykonane.appendChild(li)
        }
    }

    function przelacz () {
        gotowe = !gotowe
        ustaw()
        zapisz()
        policz()
    }

    function usunZadanie () {
        li.remove()
        zapisz()
        policz()
    }

    checkbox.addEventListener('click', przelacz)
    usun.addEventListener('click', usunZadanie)
    ustaw()
}

function poKliknieciu () {
    const wartosc = pole.value

    if (wartosc != '') {
        dodajZadanie(wartosc, false)
        pole.value = ''
        zapisz()
        policz()
    }
}

przycisk.addEventListener('click', poKliknieciu)

// Wczytanie zapisanych zadań
const iloscNiewykonanych = localStorage.getItem('iloscNiewykonanych')
for (let i = 0; i < iloscNiewykonanych; i++) {
    dodajZadanie(localStorage.getItem('niewykonane' + i), false)
}

const iloscWykonanych = localStorage.getItem('iloscWykonanych')
for (let i = 0; i < iloscWykonanych; i++) {
    dodajZadanie(localStorage.getItem('wykonane' + i), true)
}

policz()
