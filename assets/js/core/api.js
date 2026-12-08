export async function api(action, options = {}) {
    const response = await fetch(
        `api.php?action=${action}${options.query || ''}`,
        {
            method: options.method || 'GET',
            headers: {
                'Content-Type': 'application/json'
            },
            body: options.body
                ? JSON.stringify(options.body)
                : undefined
        }
    );

    let data;

    try {
        data = await response.json();
    } catch {
        throw new Error('Respons server tidak valid.');
    }

    if (!response.ok) {
        throw new Error(data.error || 'Permintaan gagal.');
    }

    return data;
}

export async function uploadProductImage(productId, file) {
    const formData = new FormData();

    formData.append('product_id', productId);
    formData.append('image', file);

    const response = await fetch(
        'api.php?action=upload-product-image',
        {
            method: 'POST',
            body: formData
        }
    );

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.error || 'Upload foto gagal.');
    }

    return result;
}
