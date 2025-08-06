export function setupPlantProductForm() {
    const form = document.getElementById("inputForm");
    const selectProduct = document.getElementById("id_product");
    const newProductInput = document.getElementById("new_product");

    if (!form) return;

    selectProduct.addEventListener("change", function () {
        if (this.value === "") {
            newProductInput.classList.remove("hidden");
        } else {
            newProductInput.classList.add("hidden");
            newProductInput.value = "";
        }
    });

    form.addEventListener("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch("/store", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
            },
            body: formData,
        })
            .then(async (res) => {
                const data = await res.json();
                alert(data.message);

                if (res.ok) {
                    form.reset();

                    if (selectProduct.value === "") {
                        newProductInput.classList.remove("hidden");
                    }
                }
            })
            .catch((error) => {
                console.error("AJAX Error:", error);
                alert("Terjadi kesalahan. Coba lagi.");
            });
    });
}
