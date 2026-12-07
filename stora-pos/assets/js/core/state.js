export let products = [];
export let categories = [];
export let cart = [];

export function setProducts(nextProducts) {
    products = nextProducts;
}

export function setCategories(nextCategories) {
    categories = nextCategories;
}

export function setCart(nextCart) {
    cart = nextCart;
}
