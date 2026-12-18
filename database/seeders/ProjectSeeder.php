<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Curated gallery projects for the Our Work page.
     * Images live in storage/app/public/projects (tracked in git).
     * Upserts by slug - safe to run repeatedly.
     */
    public function run(): void
    {
        $projects = [
        [
            'title' => 'Fitted Wardrobe with Shelves and Drawers',
            'slug' => 'fitted-wardrobe-with-shelves-and-drawers',
            'category' => 'Interiors',
            'location' => NULL,
            'summary' => 'Floor-to-ceiling white fitted wardrobe with open shelving, hanging space and soft-close drawers, built to the room\'s exact measurements.',
            'description' => 'A clean, full-height fitted wardrobe designed around the room\\u2019s dimensions \\u2014 open shelving on one side, generous hanging space in the centre and a stack of soft-close drawers below.

Finished in a durable white laminate that keeps the space bright and easy to keep tidy.',
            'image_path' => 'projects/2c34a187458269b65bdb72ce8b482ae84484417b.jpg',
            'image_alt' => 'Open white fitted wardrobe with shelves, hanging space and drawers built by Zeal Designs.',
            'sort_order' => 1,
        ],
        [
            'title' => 'Gypsum Ceiling with Timber Accents',
            'slug' => 'gypsum-ceiling-with-timber-accents',
            'category' => 'Ceilings',
            'location' => NULL,
            'summary' => 'Recessed gypsum ceiling with slatted timber inlays and a square wood-panel centrepiece, finished with clean painted edges.',
            'description' => 'A layered gypsum ceiling design combining smooth painted trays with warm slatted timber inlays and a recessed wood-panel centrepiece.

The timber details line up with the room\\u2019s window frames, tying the ceiling into the rest of the joinery.',
            'image_path' => 'projects/af061bf7e11e355ec5fd17174f3c1d8cc39568dc.jpg',
            'image_alt' => 'Gypsum ceiling with slatted timber inlays and a square wood-panel centrepiece by Zeal Designs.',
            'sort_order' => 2,
        ],
        [
            'title' => 'TV Wall Unit with Smoked Glass',
            'slug' => 'tv-wall-unit-with-smoked-glass',
            'category' => 'Interiors',
            'location' => NULL,
            'summary' => 'Modern TV wall unit with smoked-glass cabinets, grey drawer fronts and a full-height feature panel behind the screen.',
            'description' => 'A built-in media wall combining smoked-glass display cabinets with low grey drawer fronts and a dark feature panel behind the television.

Cables and devices stay hidden, while the glass fronts keep equipment visible but dust-free.',
            'image_path' => 'projects/df66a9572769c84af85c6044679a1cf0d6d55082.jpg',
            'image_alt' => 'TV wall unit with smoked-glass cabinets and grey drawers built by Zeal Designs.',
            'sort_order' => 3,
        ],
        [
            'title' => 'Carved Wooden Double Doors',
            'slug' => 'carved-wooden-double-doors',
            'category' => 'Doors',
            'location' => NULL,
            'summary' => 'Solid wooden double doors with carved panel detailing, fitted as a statement entrance to a main living space.',
            'description' => 'A pair of solid timber double doors with carved panel detailing, hung and fitted as the main entrance to a living space.

The doors are finished to bring out the natural grain, with matching frames and hardware.',
            'image_path' => 'projects/f3a5abd3c1d7bd8818eb6a4941dbeb7a3ab221f5.jpg',
            'image_alt' => 'Carved wooden double doors with panel detailing, fitted by Zeal Designs.',
            'sort_order' => 4,
        ],
        [
            'title' => 'Smoked-Glass Sliding Wardrobe',
            'slug' => 'smoked-glass-sliding-wardrobe',
            'category' => 'Interiors',
            'location' => NULL,
            'summary' => 'Fitted wardrobe with smoked-glass sliding doors and internal shelving, designed for a bright modern bedroom.',
            'description' => 'A full-height fitted wardrobe with tinted smoked-glass sliding doors that reflect light while keeping the interior partly visible.

Inside, adjustable shelving and hanging rails make full use of the wall.',
            'image_path' => 'projects/c859e92fe4df43cb52d10ba97e35af1c5bd4e43b.jpg',
            'image_alt' => 'Fitted wardrobe with smoked-glass sliding doors and internal shelving by Zeal Designs.',
            'sort_order' => 5,
        ],
        [
            'title' => 'Floating TV Console with Drawers',
            'slug' => 'floating-tv-console-with-drawers',
            'category' => 'Furniture',
            'location' => NULL,
            'summary' => 'Wall-mounted floating TV console with handleless drawer fronts, installed below a window in a bright living room.',
            'description' => 'A wall-mounted console that keeps the floor clear and the room feeling open, with three handleless drawer fronts for hidden storage.

Installed below a window so the wall above stays clean and uncluttered.',
            'image_path' => 'projects/b367055bff06e7ba57493dca03e8ce73e89c305e.jpg',
            'image_alt' => 'Wall-mounted floating TV console with three drawers below a window, built by Zeal Designs.',
            'sort_order' => 6,
        ],
        [
            'title' => 'Tiled Bathroom with Shower',
            'slug' => 'tiled-bathroom-with-shower',
            'category' => 'Bathrooms',
            'location' => NULL,
            'summary' => 'Grey-tiled bathroom fitted with a shower enclosure, wall mixer and clean white tray, completed to a watertight finish.',
            'description' => 'A compact bathroom finished in large grey tiles with a walk-in shower area, wall-mounted mixer and a low-profile white tray.

All fittings were measured and installed on site for a tight, watertight finish.',
            'image_path' => 'projects/aa7e5f4f39a6c662312d0f45af172c5b6d2e7b35.jpg',
            'image_alt' => 'Grey-tiled bathroom with shower enclosure and wall mixer fitted by Zeal Designs.',
            'sort_order' => 7,
        ],
        [
            'title' => 'Grey Wardrobe Interior with Drawers',
            'slug' => 'grey-wardrobe-interior-with-drawers',
            'category' => 'Interiors',
            'location' => NULL,
            'summary' => 'Grey fitted wardrobe interior with deep drawers, adjustable shelving and hanging space arranged for everyday use.',
            'description' => 'The inside of a fitted wardrobe finished in warm grey \\u2014 a column of deep drawers, open shelving and full-height hanging space.

Layout planned around what the client actually stores, so everything has its place.',
            'image_path' => 'projects/1931deb6fa2e4a63383f75c40335cf34052df2f7.jpg',
            'image_alt' => 'Grey fitted wardrobe interior with deep drawers and open shelving by Zeal Designs.',
            'sort_order' => 8,
        ],
        [
            'title' => 'Overhead Cabinets and Study Desk',
            'slug' => 'overhead-cabinets-and-study-desk',
            'category' => 'Interiors',
            'location' => NULL,
            'summary' => 'Wooden overhead cabinets above a study desk, combining open display shelving with closed storage in a compact room.',
            'description' => 'A compact study nook built from timber-toned overhead cabinets with open display shelves and closed cupboards above a clear desk surface.

Designed to make a small room work harder without feeling heavy.',
            'image_path' => 'projects/5cdc46502b35bfc8d03c587a5b76422797fa1796.jpg',
            'image_alt' => 'Wooden overhead cabinets and open shelves above a study desk, built by Zeal Designs.',
            'sort_order' => 9,
        ],
        [
            'title' => 'Window Bench with Storage',
            'slug' => 'window-bench-with-storage',
            'category' => 'Furniture',
            'location' => NULL,
            'summary' => 'Built-in window bench with under-seat storage, framed by white cabinetry and finished in warm timber tones.',
            'description' => 'A built-in bench under the window with deep under-seat storage, flanked by white cabinets and finished with a timber top.

A quiet spot to sit that doubles as hidden storage for a busy room.',
            'image_path' => 'projects/8a3c1239e0608fd760da44345b48ea14bde4b5a3.jpg',
            'image_alt' => 'Window bench with under-seat storage and white side cabinets built by Zeal Designs.',
            'sort_order' => 10,
        ],
        [
            'title' => 'Wardrobe with Mirror Door',
            'slug' => 'wardrobe-with-mirror-door',
            'category' => 'Interiors',
            'location' => NULL,
            'summary' => 'Fitted wardrobe with a full-length mirrored door, internal drawers and shelving in a compact bedroom.',
            'description' => 'A fitted wardrobe with a full-length mirror door that doubles the feeling of space in a compact bedroom.

Inside: a run of drawers, shelving and hanging space, all built to the room\\u2019s exact height.',
            'image_path' => 'projects/cf761f8bacd9ed5816e5f29b764511f6b9320c98.jpg',
            'image_alt' => 'Fitted wardrobe with full-length mirrored door, drawers and shelving by Zeal Designs.',
            'sort_order' => 11,
        ],
        [
            'title' => 'Recessed Ceiling with Square Cutouts',
            'slug' => 'recessed-ceiling-with-square-cutouts',
            'category' => 'Ceilings',
            'location' => NULL,
            'summary' => 'Modern gypsum ceiling with evenly spaced recessed square cutouts for downlights, installed across a long room.',
            'description' => 'A clean gypsum ceiling design with evenly spaced square recesses set out to carry downlights in a straight run.

Level, lined and ready for electrical fit-out.',
            'image_path' => 'projects/197d68026690e2a7d2ec6f792fd577ec6a200c8f.jpg',
            'image_alt' => 'Gypsum ceiling with recessed square cutouts for downlights by Zeal Designs.',
            'sort_order' => 12,
        ],
        [
            'title' => 'Vanity Desk with Mirror',
            'slug' => 'vanity-desk-with-mirror',
            'category' => 'Furniture',
            'location' => NULL,
            'summary' => 'Compact vanity desk with open shelving and a wide wall mirror, finished in white for a bright bedroom corner.',
            'description' => 'A compact vanity or dressing desk with open shelving niches and a wide wall mirror above.

Built into the corner of a bedroom to give a dedicated getting-ready space without taking over the room.',
            'image_path' => 'projects/287f98cd3652a8f38b98b24e995be1d653bf4470.jpg',
            'image_alt' => 'White vanity desk with open shelving and wide mirror built by Zeal Designs.',
            'sort_order' => 13,
        ],
        [
            'title' => 'Walnut-Finish Counter Unit',
            'slug' => 'walnut-finish-counter-unit',
            'category' => 'Furniture',
            'location' => NULL,
            'summary' => 'Long walnut-finish counter with handleless drawer fronts, built to specification and delivered to site.',
            'description' => 'A long, low counter finished in rich walnut with handleless drawer fronts running its full length.

Built off-site and delivered ready to install, as a reception desk, service counter or similar feature piece.',
            'image_path' => 'projects/63f09470a75147b674600120db937067030a31f0.jpg',
            'image_alt' => 'Long walnut-finish counter unit with handleless drawers built by Zeal Designs.',
            'sort_order' => 14,
        ],
        [
            'title' => 'Built-in Cabinet Run under Windows',
            'slug' => 'built-in-cabinet-run-under-windows',
            'category' => 'Interiors',
            'location' => NULL,
            'summary' => 'Long run of built-in white cabinets installed beneath a row of timber-framed lattice windows.',
            'description' => 'A continuous run of white base cabinets installed beneath timber-framed windows, with every unit scribed to the wall and sill.

Generous storage that keeps the window line clear and the room organised.',
            'image_path' => 'projects/e3674468fa94192f7a4bbd2ed4d1e78302ef055c.jpg',
            'image_alt' => 'Long run of white built-in cabinets beneath timber lattice windows by Zeal Designs.',
            'sort_order' => 15,
        ],
        [
            'title' => 'Tall Linen Cabinet',
            'slug' => 'tall-linen-cabinet',
            'category' => 'Furniture',
            'location' => NULL,
            'summary' => 'Tall narrow cabinet with open shelving, sized to fit an awkward alcove beside a doorway.',
            'description' => 'A tall, narrow storage cabinet with deep open shelves, built to use an awkward alcove beside a doorway.

Custom sizing means no wasted centimetres \\u2014 the unit fits the space exactly.',
            'image_path' => 'projects/b0895beebe2ae38f2ca11a168b2883de88f84155.jpg',
            'image_alt' => 'Tall narrow wooden cabinet with open shelving built by Zeal Designs.',
            'sort_order' => 16,
        ],
        ];

        foreach ($projects as $data) {
            $project = Project::updateOrCreate(["slug" => $data["slug"]], $data);

            // Timestamps are not mass-assignable, so set them directly:
            // stagger by display order so the homepage "Recently completed"
            // (latest three) shows the top-ranked projects on any machine.
            $stamp = now()->subMinutes($data["sort_order"] - 1);
            $project->timestamps = false;
            $project->created_at = $stamp;
            $project->updated_at = $stamp;
            $project->save();
        }

        $this->command->info(Project::count()." projects seeded.");
    }
}
