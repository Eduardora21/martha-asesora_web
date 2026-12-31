document.addEventListener('DOMContentLoaded', () => {
    const btnIA = document.getElementById('btnAnalizarIA');
    const inputImg = document.getElementById('imagen_principal');
    const estadoIA = document.getElementById('estadoIA');

    if (!btnIA || !inputImg || !estadoIA) return;

    const asignar = (id, valor) => {
        const el = document.getElementById(id);
        if (!el || valor === undefined || valor === null || valor === '') return;
        el.value = valor;
    };

    btnIA.addEventListener('click', async () => {
        if (!inputImg.files || inputImg.files.length === 0) {
            estadoIA.textContent = 'Primero selecciona una imagen de portada.';
            estadoIA.className = 'small text-danger';
            return;
        }

        const formData = new FormData();
        formData.append('imagen', inputImg.files[0]);

        btnIA.disabled = true;
        estadoIA.textContent = 'Analizando imagen con IA...';
        estadoIA.className = 'small text-primary';

        try {
            const resp = await fetch('../api/analizar_imagen.php', {
                method: 'POST',
                body: formData
            });
            const data = await resp.json();

            if (!data.ok || !data.datos) {
                estadoIA.textContent = data.error || 'No se pudo analizar la imagen.';
                estadoIA.className = 'small text-danger';
                return;
            }

            const d = data.datos;
            asignar('titulo', d.titulo);
            asignar('tipo_propiedad', d.tipo_propiedad);
            asignar('operacion', d.operacion);
            asignar('ubicacion', d.ubicacion);
            if (d.precio && Number(d.precio) > 0) asignar('precio', d.precio);
            asignar('moneda', d.moneda);
            asignar('area_terreno', d.area_terreno);
            asignar('area_construccion', d.area_construccion);
            if (d.habitaciones !== undefined && d.habitaciones !== null) asignar('habitaciones', d.habitaciones);
            if (d.banos !== undefined && d.banos !== null) asignar('banos', d.banos);
            asignar('resumen', d.resumen);
            asignar('descripcion', d.descripcion);

            estadoIA.textContent = '¡Listo! Revisa los datos antes de guardar.';
            estadoIA.className = 'small text-success fw-semibold';
        } catch (err) {
            estadoIA.textContent = 'Error de conexión al analizar la imagen.';
            estadoIA.className = 'small text-danger';
        } finally {
            btnIA.disabled = false;
        }
    });
});