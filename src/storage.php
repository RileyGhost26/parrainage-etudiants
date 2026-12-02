<?php
class Storage {
    private static function chemin($fichier) {
        $dossier = __DIR__ . '/../data/';
        if (!is_dir($dossier)) {
            mkdir($dossier, 0775, true);
        }
        return $dossier . $fichier . '.json';
    }

    public static function lire($fichier) {
        $chemin = self::chemin($fichier);
        if (!file_exists($chemin)) {
            file_put_contents($chemin, '[]');
        }
        $contenu = file_get_contents($chemin);
        $donnees = json_decode($contenu, true);
        return is_array($donnees) ? $donnees : [];
    }

    public static function ajouter($fichier, $element) {
        $chemin = self::chemin($fichier);
        $fp = fopen($chemin, 'c+');
        if (!$fp) {
            throw new RuntimeException("Impossible d'ouvrir le fichier JSON.");
        }
        try {
            if (!flock($fp, LOCK_EX)) {
                throw new RuntimeException("Verrouillage impossible.");
            }
            $contenu = stream_get_contents($fp);
            $donnees = json_decode($contenu ?: '[]', true);
            if (!is_array($donnees)) $donnees = [];
            $donnees[] = $element;
            rewind($fp);
            ftruncate($fp, 0);
            fwrite($fp, json_encode($donnees, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            fflush($fp);
            flock($fp, LOCK_UN);
        } finally {
            fclose($fp);
        }
        return true;
    }

    public static function remplacer($fichier, $donnees) {
        $chemin = self::chemin($fichier);
        $json = json_encode($donnees, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false) throw new RuntimeException("Données JSON invalides.");
        return file_put_contents($chemin, $json, LOCK_EX) !== false;
    }
}
