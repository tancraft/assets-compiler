# Asset Compiler

**Asset Compiler** est une classe PHP minimaliste permettant de **compiler, minifier et mettre en cache** vos fichiers CSS et JS pour la production.

Elle est conçue pour être simple à utiliser, tout en montrant comment **structurer un projet avec des fichiers séparés**. Idéal pour les petits projets ou pour apprendre à gérer un pipeline léger d’assets.

---

## Fonctionnalités

* Concatène plusieurs fichiers CSS ou JS en un seul fichier compilé.
* Minification CSS :

  * Suppression des commentaires
  * Compression des espaces multiples
  * Nettoyage autour des symboles `{ } ; : ,`
* Minification JS :

  * Suppression des `import` et `export`
  * Suppression des commentaires `/* ... */` et `// ...`
  * Compression des espaces multiples (conserve la structure multi-lignes)
* Mise en cache côté serveur avec vérification des dates de modification des fichiers sources.
* Compatible Dev / Prod :

  * **Dev** : fichiers modulaires avec `import/export`
  * **Prod** : JS compilé prêt à être servi sans modules

---

## Note sur le mode développement

Pendant la partie développement, certains fichiers CSS restent séparés et la balise `<script type="module">` est volontairement laissée en commentaire pour le JS.

Cela permet de travailler avec les modules et imports de manière claire, sans perturber le flux de compilation pour la production.

Le mode développement n'a pas été approfondi car il ne fait pas partie d’un projet de framework complet : il s’agit uniquement d’une aide pour le développement local et le testing des assets.

---

## Remarque sur les icônes

Toutes les icônes présentes dans le projet proviennent de **Google Material Icons** et sont utilisées via des balises SVG. Elles sont intégrées directement dans le HTML et permettent un rendu vectoriel clair et personnalisable.

---

## Installation

Clonez le repo :

```bash
git clone https://github.com/votre-utilisateur/asset-compiler.git
```

Incluez la classe dans votre projet :

```php
require_once __DIR__ . "/AssetCompiler.php";
```

---

## Exemple d’utilisation

### CSS

```php
$cssCompiler = new AssetCompiler(
    [
        __DIR__ . "/assets/css/global/*.css",
        __DIR__ . "/assets/css/layouts/*.css",
        __DIR__ . "/assets/css/components/*.css",
        __DIR__ . "/assets/css/main.css"
    ],
    __DIR__ . "/cache/compiled.css",
    "css"
);

$cssCompiler->output();
```

### JS

```php
$jsCompiler = new AssetCompiler(
    [
        __DIR__ . "/assets/js/layouts/*.js",
        __DIR__ . "/assets/js/components/*.js",
        __DIR__ . "/assets/js/main.js"
    ],
    __DIR__ . "/cache/compiled.js",
    "js"
);

$jsCompiler->output();
```

---

## Exemple concret : barre admin

Le projet contient un exemple de **barre admin** pour illustrer l’usage :

* Fichiers JS séparés par fonctionnalité (`Sidebar.js`, `Dropdown.js`)
* Fichiers CSS séparés par layout et composants (`sidebar.css`, `dropdown.css`)

Avantage : le code reste **organisé par classes et fichiers**, puis compilé pour la production.

---

## Avantages

* Minimaliste : pas besoin de Node ou Webpack.
* Facile à comprendre et adapter.
* Idéal pour les projets PHP petits ou moyens.

---

## Limitations

* Minification JS simple : certaines constructions avancées (template literals multi-lignes, regex complexes) ne sont pas prises en charge.
* Pas de gestion d’ordre complexe ou de dépendances entre fichiers JS.
* CSS compilé sur une seule ligne, JS conservé multi-lignes pour éviter les erreurs.

---

## License

MIT – libre à utiliser et modifier.
