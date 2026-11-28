# Datos geográficos de la región Arequipa

`region-arequipa.json` contiene los 109 distritos de las 8 provincias de la región Arequipa:
código de ubigeo (INEI), provincia, distrito, ubicación de la capital del distrito y su contorno simplificado
(coordenadas `[latitud, longitud]` con 4 decimales).

Fuentes:

- Capitales y nombres: Castagnetto, J. M. (2021). *ubigeo-peru-aumentado* [Conjunto de datos].
  https://github.com/jmcastagnetto/ubigeo-peru-aumentado (licencia MIT).
- Contornos de los distritos: Eladio, J. *peru-geojson* (`peru_distrital_simple.geojson`) [Conjunto de datos].
  https://github.com/juaneladio/peru-geojson (Mozilla Public License 2.0). Por esa licencia, este archivo de datos
  derivado también se distribuye bajo la MPL 2.0.

Los nombres se escribieron con tildes según la denominación oficial (por ejemplo, Camaná, Caravelí, Sabandía).
Los contornos están simplificados: la aplicación acepta un margen de 3 km para no rechazar reportes en la costa.
