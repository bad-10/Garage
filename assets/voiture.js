
const addImage = document.querySelector('#add-image')
addImage.addEventListener('click', () => {
    const widgetCounter = document.querySelector('#widgets-counter')
    const index = +widgetCounter.value                       
    const carImages = document.querySelector('#car_images')
    const prototype = carImages.dataset.prototype.replace(/__name__/g, index)
    carImages.insertAdjacentHTML('beforeend', prototype)
    widgetCounter.value = index + 1
    handleDeleteButtons()
})


const updateCounter = () => {
    const count = document.querySelectorAll('#car_images div.form-group').length
    document.querySelector('#widgets-counter').value = count
}


const handleDeleteButtons = () => {
    const deletes = document.querySelectorAll("button[data-action='delete']")
    deletes.forEach(button => {
        button.onclick = () => {
            const elementTarget = document.querySelector(button.dataset.target)
            if (elementTarget) {
                elementTarget.remove()
            }
        }
    })
}

updateCounter()
handleDeleteButtons()