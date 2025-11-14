// api_cliente/js/api.js
let timeout = null;

async function buscarCelulares() {
    const searchInput = document.getElementById('search');
    const resultadosDiv = document.getElementById('resultados');

    if (!searchInput) {
        console.error('Error: No se encontró el elemento #search');
        return;
    }

    const search = searchInput.value.trim();

    // Limpiar resultados si el campo está vacío
    if (!search) {
        resultadosDiv.innerHTML = '';
        return;
    }

    // Mostrar loading
    resultadosDiv.innerHTML = `
        <div class="loading">
            <i class="fas fa-spinner fa-spin"></i> Buscando celulares...
        </div>
    `;

    // Cancelar la búsqueda anterior si existe
    if (timeout) {
        clearTimeout(timeout);
    }

    // Esperar 500ms después de que el usuario deje de escribir
    timeout = setTimeout(async () => {
        try {
            const formData = new FormData();
            formData.append('search', search);

            const response = await fetch('api_handler.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (!data.status) {
                Swal.fire({
                    icon: data.type || 'error',
                    title: data.type === 'error' ? 'Error' : 'Advertencia',
                    text: data.msg,
                    confirmButtonColor: '#667eea'
                });
                resultadosDiv.innerHTML = '';
                return;
            }

            if (data.data.length === 0) {
                resultadosDiv.innerHTML = `
                    <div class="no-results">
                        <i class="fas fa-info-circle"></i> No se encontraron celulares con el criterio: "<strong>${search}</strong>"
                    </div>
                `;
                return;
            }

            let html = '';
            data.data.forEach(celular => {
                const highlight = (text) => {
                    if (!text) return '';
                    const regex = new RegExp(search, 'gi');
                    return text.replace(regex, match => `<mark>${match}</mark>`);
                };

                html += `
                    <div class="celular-card">
                        <div class="celular-header">
                            <div class="celular-icon"><i class="fas fa-mobile-alt"></i></div>
                            <div>
                                <h3 class="celular-marca">${highlight(celular.marca)}</h3>
                                <p class="celular-modelo">${highlight(celular.modelo)}</p>
                            </div>
                        </div>
                        <div class="celular-info">
                            <p><i class="fas fa-barcode"></i> IMEI: ${highlight(celular.imei)}</p>
                            <p><i class="fas fa-tag"></i> Serie: ${highlight(celular.numero_serie)}</p>
                            <p><i class="fas fa-microchip"></i> Procesador: ${celular.procesador || 'No especificado'}</p>
                            <p><i class="fas fa-tv"></i> Pantalla: ${celular.pantalla || 'No especificado'}</p>
                            <p><i class="fas fa-camera"></i> Cámara: ${celular.camara_principal_mpx} MP</p>
                            <p><i class="fas fa-battery-full"></i> Batería: ${celular.bateria_mah} mAh</p>
                            <p><i class="fas fa-memory"></i> RAM: ${celular.ram_gb} GB</p>
                            <p><i class="fas fa-hdd"></i> Almacenamiento: ${celular.almacenamiento_gb} GB</p>
                            <p><i class="fas fa-dollar-sign"></i> Precio: $${celular.precio_usd}</p>
                        </div>
                    </div>
                `;
            });

            resultadosDiv.innerHTML = html;

        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Ocurrió un error al buscar los celulares.',
                confirmButtonColor: '#667eea'
            });
            resultadosDiv.innerHTML = '';
        }
    }, 500); // Esperar 500ms
}
