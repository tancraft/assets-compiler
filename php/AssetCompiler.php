<?php
/**
 * AssetCompiler
 * 
 * Classe minimale pour compiler et mettre en cache des fichiers CSS ou JS.
 * 
 * Fonctionnement général :
 * 1. Vérifie si un fichier cache existe et est encore valide.
 * 2. Si oui, renvoie directement le contenu du cache.
 * 3. Sinon, lit tous les fichiers sources, les concatène, minifie et crée le cache.
 * 4. Envoie le contenu final au navigateur avec les bons headers.
 */

class AssetCompiler {
    private array $sources; // Liste de fichiers ou motifs (ex: "assets/css/*.css")
    private string $cacheFile; // Chemin du fichier cache généré
    private int $cacheTime; // Durée de validité du cache en secondes
    private string $type; // Type d'asset : "css" ou "js"

    /**
     * Constructeur
     *
     * @param array  $sources   Liste de fichiers ou motifs à compiler
     * @param string $cacheFile Chemin du fichier cache à générer
     * @param string $type      Type de fichier : "css" (default) ou "js"
     * @param int    $cacheTime Durée de validité du cache (default 86400 = 24h)
     */

    public function __construct(array $sources, string $cacheFile, string $type = "css", int $cacheTime = 86400) {
        $this->sources   = $sources;
        $this->cacheFile = $cacheFile;
        $this->cacheTime = $cacheTime;
        $this->type      = strtolower($type);
    }

    /**
     * Génère la sortie du fichier compilé
     */
    public function output(): void {
        // Définition du header en fonction du type
        if ($this->type === "css") {
            header("Content-Type: text/css; charset=UTF-8");
        } elseif ($this->type === "js") {
            header("Content-Type: application/javascript; charset=UTF-8");
        } else {
            header("Content-Type: text/plain; charset=UTF-8");
        }

        // Définition du cache côté navigateur
        header("Cache-Control: public, max-age={$this->cacheTime}");

        // Si le cache est valide, on renvoie directement
        if ($this->isValid()) {
            readfile($this->cacheFile);
            exit;
        }

        // Sinon, on compile les sources et on écrit le cache
        $content = $this->compile();
        $this->writeCache($content);

        echo $content;
        exit;
    }
    /**
     * Vérifie si le cache existe et est à jour
     *
     * @return bool true si le cache est valide
     */
    private function isValid(): bool {
        if (!file_exists($this->cacheFile)) {
            return false;
        }

        $cacheMtime = filemtime($this->cacheFile);

        // On vérifie si un des fichiers sources a été modifié après la création du cache
        foreach ($this->sources as $pattern) {
            foreach (glob($pattern) as $file) {
                if (filemtime($file) > $cacheMtime) {
                    return false;
                }
            }
        }
        return true;
    }

    /**
     * Concatène et minifie les fichiers sources
     * 
     * Fonctionnement général :
     * 1. Concatène tous les fichiers correspondant aux motifs fournis.
     * 2. Si le type est CSS :
     *    - Supprime les commentaires /* ... * /.
     *    - Remplace les espaces multiples par un seul.
     *    - Supprime les espaces autour des symboles CSS { } ; : ,.
     * 3. Si le type est JS :
     *    - Supprime toutes les lignes d'import ES6.
     *    - Supprime "export" devant class, function, const, let, var.
     *    - Supprime "export default".
     *    - Supprime les commentaires multi-lignes /* ... * /.
     *    - Supprime les commentaires // en ligne.
     *    - Supprime les lignes vides.
     *    - Compresse les espaces multiples sur chaque ligne, mais conserve les lignes séparées pour éviter les erreurs de syntaxe.
     *
     * @return string Contenu compilé et minifié
     */
    private function compile(): string {
        $content = "";

        // Lecture et concaténation de tous les fichiers correspondants aux motifs
        foreach ($this->sources as $pattern) {
            foreach (glob($pattern) as $file) {
                $content .= file_get_contents($file) . "\n";
            }
        }

        // Minification
        if ($this->type === "css") {
            $content = preg_replace('!/\*.*?\*/!s', '', $content);
            $content = preg_replace('/\s+/', ' ', $content);
            $content = preg_replace('/\s*([{};:,])\s*/', '$1', $content);
        } elseif ($this->type === "js") {

            $content = preg_replace('/^\s*import\s.*?;\s*$/m', '', $content);
        
            $content = preg_replace('/^\s*export\s+(class|function|const|let|var)\s+/m', '$1 ', $content);
        
            $content = preg_replace('/^\s*export\s+default\s+/m', '', $content);
        
            $content = preg_replace('!/\*.*?\*/!s', '', $content);
        
            $content = preg_replace('/^\s*\/\/[^\r\n]*$/m', '', $content);
        
            $content = preg_replace('/^\s*[\r\n]/m', '', $content);
            $lines = array_map(function ($line) {
                return preg_replace('/\s+/', ' ', trim($line));
            }, explode("\n", $content));
        
            $content = implode("\n", $lines);
        }

        return trim($content);
    }
    
    /**
     * Écrit le contenu compilé dans le fichier cache
     *
     * @param string $content Contenu à écrire
     */
    private function writeCache(string $content): void {
        $dir = dirname($this->cacheFile);

        // Crée le dossier si nécessaire
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // Écrit le contenu en verrouillant le fichier pour éviter les collisions
        if (file_put_contents($this->cacheFile, $content, LOCK_EX) === false) {
            error_log("Impossible d'écrire le cache : {$this->cacheFile}");
        }
    }
}
