<!--<script type="text/javascript" src="https://api.mapy.cz/loader.js"></script>
<script type="text/javascript">Loader.load();</script>
<script type="text/javascript">Loader.lang = "cs"; Loader.load(null, {poi:true});</script>-->

<div id="mapa"></div>

<style>
    .smap img { max-width: none !important;}
    img { max-width: auto !important; }
</style>

<script type="text/javascript">
    const apiKey = 'Vu8Xzq0Aj-XWNCeaopJPXsdXT_f4SanEtLf2qEoH4UY'; //local
    //mrkniapi@seznam.cz
    //Abcd_1234

    window.smap = function map(points, mapName, moveMe) {
        let map;
        const stred = [15.33, 49.74];

        let bodyClass = document.body.classList;
        let zoomLevel = 7;

        if (bodyClass.contains('single-nemovitost')) {
            zoomLevel = 17;
        }

        map = new maplibregl.Map({
            container: mapName || 'mapa',
            style: {
                version: 8,
                sources: {
                    'basic-tiles': {
                        type: 'raster',
                        url: `https://api.mapy.cz/v1/maptiles/basic/tiles.json?apikey=` + apiKey,
                        tileSize: 256
                    },
                },
                layers: [{
                    id: 'tiles',
                    type: 'raster',
                    source: 'basic-tiles',
                }],
            },
            center: stred,
            zoom: zoomLevel,
        });

        if (moveMe) {
            map.addControl(new maplibregl.NavigationControl());
        }

        const bounds = new maplibregl.LngLatBounds();

        points.forEach(point => {
            const coords = point.coords.replace(/[NE]/g, '').split(',').map(Number);

            if (coords.length === 2) {
                const longitude = coords[0];
                const latitude = coords[1];

                const iconUrl = point.iconUrl || 'https://api.mapy.cz/img/api/marker/drop-red.png';
                const el = document.createElement('div');
                el.className = 'marker';
                el.style.backgroundImage = `url(${iconUrl})`;
                el.style.width = '50px';
                el.style.height = '50px';
                el.style.backgroundSize = 'cover';

                let popupContent = '';
                if (point.card) {
                    const header = point.card.header ? `${point.card.header}` : '';
                    const body = point.card.body ? `${point.card.body}` : '';
                    const footer = point.card.footer ? `${point.card.footer}` : '';
                    popupContent = `${header}${body}${footer}`;
                }

                const marker = new maplibregl.Marker(el)
                    .setLngLat([longitude, latitude])
                    .setPopup(new maplibregl.Popup({ offset: 25 }).setHTML(popupContent))
                    .addTo(map);

                bounds.extend([longitude, latitude]);
            } else {
                console.error(`Invalid coordinates for point: ${JSON.stringify(point)}`);
            }
        });

        if (points.length === 1 && bodyClass.contains('single-nemovitost')) {
            const coords = points[0].coords.replace(/[NE]/g, '').split(',').map(Number);
            map.setCenter([coords[0], coords[1]]);
            map.setZoom(zoomLevel);
        }

        else if (points.length > 0) {
            map.fitBounds(bounds, {
                padding: 50,
                maxZoom: zoomLevel,
            });
        }
    }

    @if($async)
        window.loadSmap = function() {
        Loader.async = true;
        Loader.load(null, null, window.smap({!! json_encode($points) !!}, 'mapa', true));
    };
    @else
    window.smap({!! json_encode($points) !!}, 'mapa', true);
    @endif
</script>
