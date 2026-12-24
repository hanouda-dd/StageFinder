import { useEffect, useState } from "react";
import "./App.css";

function App() {
  const [offres, setOffres] = useState([]);
  const [recherche, setRecherche] = useState("");
  const [ville, setVille] = useState("Toutes");
  const [favoris, setFavoris] = useState([]);
  const [candidatures, setCandidatures] = useState([]);
  const [erreur, setErreur] = useState("");

  useEffect(() => {
    fetch("http://localhost/stagefinder/api.php")
      .then((response) => {
        if (!response.ok) {
          throw new Error("Erreur serveur");
        }
        return response.json();
      })
      .then((data) => {
        if (Array.isArray(data)) {
          setOffres(data);
        } else {
          setErreur(data.erreur || "Erreur de données");
        }
      })
      .catch(() => {
        setErreur("Impossible de charger les offres.");
      });
  }, []);

  const resultats = offres.filter((offre) =>
    String(offre.titre || "")
      .toLowerCase()
      .includes(recherche.toLowerCase()) &&
    (ville === "Toutes" || offre.ville === ville)
  );

  function ajouterFavori(id) {
    if (favoris.includes(id)) {
      setFavoris(favoris.filter((item) => item !== id));
    } else {
      setFavoris([...favoris, id]);
    }
  }

  function postuler(id) {
    if (!candidatures.includes(id)) {
      setCandidatures([...candidatures, id]);
    }
  }

  return (
    <div className="container">
      <h1>StageFinder</h1>
      <h2>Trouvez votre stage facilement</h2>

      <input
        type="text"
        placeholder="Rechercher un stage..."
        value={recherche}
        onChange={(e) => setRecherche(e.target.value)}
      />

      <select value={ville} onChange={(e) => setVille(e.target.value)}>
        <option value="Toutes">Toutes les villes</option>
        {[...new Set(offres.map((o) => o.ville))].map((v) => (
          <option key={v} value={v}>{v}</option>
        ))}
      </select>

      <h3>Offres de stage ({resultats.length})</h3>

      {erreur && <p>{erreur}</p>}

      {resultats.map((offre) => (
        <div className="card" key={offre.id}>
          <h3>{offre.titre}</h3>
          <p>Entreprise : {offre.entreprise}</p>
          <p>Ville : {offre.ville}</p>
          <p>{offre.description}</p>

          <button onClick={() => ajouterFavori(offre.id)}>
            {favoris.includes(offre.id) ? "Retirer favori" : "Favoris"}
          </button>

          <button onClick={() => postuler(offre.id)}>
            {candidatures.includes(offre.id)
              ? "Candidature envoyée"
              : "Postuler"}
          </button>
        </div>
      ))}

      {resultats.length === 0 && !erreur && (
        <p>Aucune offre trouvée.</p>
      )}

      <h3>Mes favoris : {favoris.length}</h3>
      <h3>Mes candidatures : {candidatures.length}</h3>
    </div>
  );
}

export default App;