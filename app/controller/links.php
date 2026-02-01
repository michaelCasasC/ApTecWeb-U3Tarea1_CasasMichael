<?php

$title = "Proyectos";

/*
|--------------------------------------------------------------------------
| Arreglo bidimensional de enlaces categorizados
|--------------------------------------------------------------------------
| Primera dimensión = categorías
| Segunda dimensión = enlaces de cada categoría
| Cada enlace tiene: url y descripcion
*/

$enlacesCategorizados = [

    "Herramientas de Desarrollo" => [
        [
            "url" => "https://git-scm.com/",
            "descripcion" => "Sistema de control de versiones distribuido."
        ],
        [
            "url" => "https://code.visualstudio.com/",
            "descripcion" => "Editor de código fuente ligero pero potente."
        ]
    ],

    "Recursos Educativos" => [
        [
            "url" => "https://www.php.net/manual/es/",
            "descripcion" => "Manual oficial de PHP en español."
        ],
        [
            "url" => "https://developer.mozilla.org/es/docs/Web",
            "descripcion" => "Recursos para desarrolladores web."
        ]
    ],

    "Frameworks PHP" => [
        [
            "url" => "https://laravel.com/",
            "descripcion" => "Framework PHP elegante y moderno."
        ],
        [
            "url" => "https://symfony.com/",
            "descripcion" => "Componentes PHP reutilizables."
        ]
    ],

    "Diseño Web" => [
        [
            "url" => "https://tailwindcss.com/",
            "descripcion" => "Framework CSS utility-first."
        ],
        [
            "url" => "https://figma.com/",
            "descripcion" => "Herramienta colaborativa de diseño UI/UX."
        ]
    ]
];

require __DIR__ . '/../../resources/links.template.php';
