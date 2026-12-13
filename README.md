# NOLA History: a New Orleans Historical Layar archive

An archive of Jaelle Scheuerman’s location-based augmented reality integration for **New Orleans Historical**, developed while she was Manager of Technology Initiatives at Tulane’s Newcomb College Institute and as part of an Augmented Reality course during her master’s studies in Human–Computer Interaction at Iowa State University. The project connected historical stories and photographs to their geographic locations, allowing people to encounter local history through the Layar mobile app.

The preserved experience appears as **NOLA History** in the screenshots below. A person could view nearby places, select a historical image, read a short description, and follow a link to the full story. In the camera view, historical material appeared over the present-day surroundings.

## The original experience

### History in the camera view

![Original NOLA History camera view showing a historical photograph of New Doris Hall over the present-day surroundings, a fleur-de-lis hotspot, and Read more and Take me there actions.](screenshots/nolahistory01.png)

The New Doris Hall example shows a historical photograph in the camera view, with a title, description, distance, and actions to read more or navigate to the place.

### Nearby places as a list

![Original NOLA History nearby-places list showing New Doris Hall, Warren House, and Broadway Campus Gymnasium, Pool, and Woodward Way, each with a historical image, description, and distance.](screenshots/nolahistory02.png)

The list offered another way to browse nearby stories. These entries connect buildings and spaces on Newcomb’s campus with photographs and accounts of their earlier uses.

Both images are preserved original screenshots. The source and screenshots are archived as supplied; their exact original capture and deployment dates have not been established.

## Project background and contribution

As Manager of Technology Initiatives at Tulane’s Newcomb College Institute, Jaelle supported New Orleans Historical through technical setup and managing student interns who entered data for curated places. This repository preserves the Layar integration associated with that work.

The integration made existing cultural content available through a different interface: geographically anchored points of interest and historical images in a mobile augmented reality browser. It connected the collection’s stories to the places they describe, while linking people back to New Orleans Historical for the full interpretation.

The historical research, stories, photographs, and source-site content belong to their respective creators and collections. This archive documents Jaelle’s technical integration work.

## How it worked

1. **Read a map export.** The PHP adapter loads a saved KML export from New Orleans Historical. The preserved `map.xml` contains **67 places**, including titles, coordinates, image references, and story links.
2. **Translate places into hotspots.** For each KML placemark, the adapter builds a Layar point of interest with a geographic anchor, title, short description, image reference, and source attribution.
3. **Define the interactions.** A hotspot can load its historical image or open the corresponding story. The adapter supplies Layar-specific actions and display settings.
4. **Return data to the app.** The PHP endpoint emits a JSON response that the Layar client could use to display the layer. The mobile client supplied the camera and location-based viewing experience.

The custom adapter is preserved in `original/index.php`, alongside its backup and map snapshot. The surrounding source archive also contained Layar-provided example/library files; this repository keeps the project-specific New Orleans Historical folder and its assets.

## What is preserved

| File | Contents |
| --- | --- |
| `original/index.php` | Original KML-to-Layar PHP adapter. |
| `original/index.php.bak` | Preserved backup version of the adapter. |
| `original/map.xml` | Historical KML snapshot containing 67 places. |
| `original/images/` | Original hotspot/display image assets. |
| `screenshots/` | Original camera-overlay and nearby-list screenshots. |
| `SHA256SUMS` | Checksums for the preserved source, data, and image files. |

The source and images are unmodified. External URLs, protocol references, and domain names remain as they appear in the originals. Historical photographs are referenced by the KML; they have not been downloaded into a new collection here.

## Archive status

This repository preserves the code and story of the historical integration. It does not provide a hosted replacement for Layar. Recreating the complete experience would require the original client/platform or a separate implementation of its display and interaction behavior.

The map is a saved historical snapshot. Its content and links may differ from the current [New Orleans Historical website](https://neworleanshistorical.org/). The screenshots illustrate the original experience; the archived PHP has not been executed or verified against a current Layar service.

## Credits and rights

- **Technical integration:** Jaelle Scheuerman.
- **Historical stories and photographs:** New Orleans Historical and the contributors and collections credited by the original source.
- **Mobile platform and interface:** Layar.

Source attribution embedded in the originals is preserved. The screenshots include Layar interface elements and historical collection images; this archive does not grant new rights to those third-party materials or apply a blanket license to the collection. Consult the original creators and source credits for reuse.
