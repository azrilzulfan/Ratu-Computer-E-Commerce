const tabBtns = document.querySelectorAll(".tab-btn")
const tabContents = document.querySelectorAll(".tab-content")

tabBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    tabBtns.forEach((b) => b.classList.remove("active"))
    tabContents.forEach((content) => content.classList.remove("active"))

    btn.classList.add("active")

    const tabId = btn.getAttribute("data-tab")
    document.getElementById(tabId).classList.add("active")
  })
})

if (tabBtns.length > 0) {
  tabBtns[0].classList.add("active")
}