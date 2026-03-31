<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use App\Models\Patient;
use App\Models\RendezVous;
use App\Models\Avis;
use App\Models\Message;
use App\Models\Materiel;
use Illuminate\Http\Request;

class MedecinWebController extends Controller
{
    public function dashboard()
    {
        $medecin = Medecin::where('user_id', auth()->id())->first();
        
        if (!$medecin) {
            $user = auth()->user();
            $medecin = Medecin::create([
                'user_id' => $user->id,
                'nom' => $user->name,
                'prenom' => '',
                'specialite' => 'Généraliste',
                'telephone' => $user->telephone ?? '',
                'email' => $user->email,
                'ville' => '',
                'adresse' => '',
                'accepte_nouveaux_patients' => 1,
            ]);
        }

        $rdvAujourdhui = RendezVous::where('medecin_id', $medecin->id)
            ->whereDate('date_heure', today())
            ->where('statut', '!=', 'annule')
            ->with('patient')
            ->orderBy('date_heure')
            ->get();

        $rdvAVenir = RendezVous::where('medecin_id', $medecin->id)
            ->where('date_heure', '>', now())
            ->whereDate('date_heure', '<=', now()->addDays(7))
            ->where('statut', '!=', 'annule')
            ->with('patient')
            ->orderBy('date_heure')
            ->get();

        $stats = [
            'total_patients' => Patient::count(),
            'rdv_aujourdhui' => $rdvAujourdhui->count(),
            'rdv_semaine' => $rdvAVenir->count(),
            'avis_total' => Avis::where('medecin_id', $medecin->id)->count(),
            'note_moyenne' => Avis::where('medecin_id', $medecin->id)->avg('note') ?? 0,
            'messages_non_lus' => Message::where('destinataire_id', $medecin->id)
                ->where('destinataire_type', 'medecin')
                ->where('lu', false)
                ->count(),
        ];

        return view('medecin.dashboard', compact('medecin', 'rdvAujourdhui', 'rdvAVenir', 'stats'));
    }

    public function patients(Request $request)
    {
        $medecin = Medecin::where('user_id', auth()->id())->first();
        
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            });
        }

        $patients = $query->paginate(15);

        return view('medecin.patients', compact('medecin', 'patients'));
    }

    public function rendezvous(Request $request)
    {
        $medecin = Medecin::where('user_id', auth()->id())->first();

        $query = RendezVous::where('medecin_id', $medecin->id)->with('patient');

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('date')) {
            $query->whereDate('date_heure', $request->date);
        }

        $rendezvous = $query->orderBy('date_heure', 'desc')->paginate(20);

        return view('medecin.rendezvous', compact('medecin', 'rendezvous'));
    }

    public function updateRendezVousStatut(Request $request, $id)
    {
        $medecin = Medecin::where('user_id', auth()->id())->first();
        $rdv = RendezVous::where('medecin_id', $medecin->id)->findOrFail($id);
        $rdv->update(['statut' => $request->statut]);
        return redirect()->back()->with('success', 'Statut mis à jour');
    }

    public function avis()
    {
        $medecin = Medecin::where('user_id', auth()->id())->first();

        $avis = Avis::where('medecin_id', $medecin->id)
            ->with('patient')
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Avis::where('medecin_id', $medecin->id)->count(),
            'moyenne' => Avis::where('medecin_id', $medecin->id)->avg('note') ?? 0,
        ];

        return view('medecin.avis', compact('medecin', 'avis', 'stats'));
    }

    public function profil()
    {
        $medecin = Medecin::where('user_id', auth()->id())->with('tarifs')->first();
        return view('medecin.profil', compact('medecin'));
    }

    public function materiels(Request $request)
    {
        $medecin = Medecin::where('user_id', auth()->id())->first();

        $query = Materiel::where('medecin_id', $medecin->id);

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $materiels = $query->latest()->paginate(20);

        $stats = [
            'total' => Materiel::where('medecin_id', $medecin->id)->count(),
            'stock_bas' => Materiel::where('medecin_id', $medecin->id)->whereColumn('quantite', '<=', 'quantite_min')->count(),
            'hors_service' => Materiel::where('medecin_id', $medecin->id)->where('statut', 'hors_service')->count(),
        ];

        return view('medecin.materiels', compact('medecin', 'materiels', 'stats'));
    }

    public function storeMateriel(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'reference' => 'nullable|string',
            'categorie' => 'required|in:equipement,consommable,medicament',
            'quantite' => 'required|integer|min:0',
            'quantite_min' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'date_achat' => 'nullable|date',
            'prix_unitaire' => 'nullable|numeric|min:0',
            'statut' => 'required|in:disponible,en_maintenance,hors_service',
        ]);

        $medecin = Medecin::where('user_id', auth()->id())->first();

        Materiel::create([
            'medecin_id' => $medecin->id,
            'nom' => $request->nom,
            'reference' => $request->reference,
            'categorie' => $request->categorie,
            'quantite' => $request->quantite,
            'quantite_min' => $request->quantite_min,
            'description' => $request->description,
            'date_achat' => $request->date_achat,
            'prix_unitaire' => $request->prix_unitaire,
            'statut' => $request->statut,
        ]);

        return redirect()->route('medecin.materiels')->with('success', 'Matériel ajouté avec succès');
    }

    public function updateMateriel(Request $request, $id)
    {
        $medecin = Medecin::where('user_id', auth()->id())->first();
        $materiel = Materiel::where('medecin_id', $medecin->id)->findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'statut' => 'required|in:disponible,en_maintenance,hors_service',
        ]);

        $materiel->update([
            'nom' => $request->nom,
            'reference' => $request->reference,
            'categorie' => $request->categorie,
            'quantite' => $request->quantite,
            'quantite_min' => $request->quantite_min,
            'description' => $request->description,
            'prix_unitaire' => $request->prix_unitaire,
            'statut' => $request->statut,
        ]);

        return redirect()->route('medecin.materiels')->with('success', 'Matériel mis à jour');
    }

    public function destroyMateriel($id)
    {
        $medecin = Medecin::where('user_id', auth()->id())->first();
        $materiel = Materiel::where('medecin_id', $medecin->id)->findOrFail($id);
        $materiel->delete();
        return redirect()->route('medecin.materiels')->with('success', 'Matériel supprimé');
    }

    public function messages()
    {
        $medecin = Medecin::where('user_id', auth()->id())->first();

        $messages = Message::where(function($q) use ($medecin) {
            $q->where('expediteur_id', $medecin->id)
              ->where('expediteur_type', 'medecin');
        })->orWhere(function($q) use ($medecin) {
            $q->where('destinataire_id', $medecin->id)
              ->where('destinataire_type', 'medecin');
        })->orderBy('created_at', 'asc')->get();

        return view('medecin.messages', compact('medecin', 'messages'));
    }

    public function conversation($patientId)
    {
        $medecin = Medecin::where('user_id', auth()->id())->first();
        
        if (!$medecin) {
            return redirect()->route('medecin.dashboard')->with('error', 'Médecin non trouvé');
        }
        
        $patient = Patient::findOrFail($patientId);

        $messages = Message::where(function($q) use ($patient, $medecin) {
            $q->where('expediteur_type', 'patient')
              ->where('expediteur_id', $patient->id)
              ->where('destinataire_type', 'medecin')
              ->where('destinataire_id', $medecin->id);
        })->orWhere(function($q) use ($patient, $medecin) {
            $q->where('expediteur_type', 'medecin')
              ->where('expediteur_id', $medecin->id)
              ->where('destinataire_type', 'patient')
              ->where('destinataire_id', $patient->id);
        })->orderBy('created_at', 'asc')->get();

        Message::where('expediteur_type', 'patient')
            ->where('expediteur_id', $patient->id)
            ->where('destinataire_type', 'medecin')
            ->where('destinataire_id', $medecin->id)
            ->where('lu', false)
            ->update(['lu' => true]);

        return view('medecin.conversation', compact('medecin', 'patient', 'messages'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'contenu' => 'required|string',
        ]);

        $medecin = Medecin::where('user_id', auth()->id())->first();

        if (!$medecin) {
            return redirect()->back()->with('error', 'Médecin non trouvé');
        }

        Message::create([
            'expediteur_id' => $medecin->id,
            'expediteur_type' => 'medecin',
            'destinataire_id' => $request->patient_id,
            'destinataire_type' => 'patient',
            'contenu' => $request->contenu,
            'lu' => false,
        ]);

        return redirect()->route('medecin.messages.conversation', $request->patient_id)
            ->with('success', 'Message envoyé');
    }
}