<?php

namespace App\Controller;

use App\Entity\Professional;
use App\Entity\Baby_sitters;
use App\Entity\Dames_accompagnement;
use App\Entity\Infirmier;
use App\Entity\Kine;
use App\Entity\Psychologues;

use App\Repository\ProfessionalRepository;
use App\Repository\Baby_sittersRepository;
use App\Repository\Dames_accompagnementRepository;
use App\Repository\InfirmierRepository;
use App\Repository\KineRepository;
use App\Repository\PsychologuesRepository;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

#[Route('')] // Racine propre
class ProfileController extends AbstractController
{
    public function __construct(
        private readonly ProfessionalRepository         $professionalRepo,
        private readonly Baby_sittersRepository         $babySitterRepo,
        private readonly Dames_accompagnementRepository $dameRepo,
        private readonly InfirmierRepository            $infirmierRepo,
        private readonly KineRepository                 $kineRepo,
        private readonly PsychologuesRepository         $psychologueRepo,
        private readonly EntityManagerInterface         $em
    ) {}

    // PAGE D'ACCUEIL
    #[Route('/profile', name: 'profile_index')]
    public function index(): Response
    {
        return $this->render('profile/index.html.twig');
    }

    // FORMULAIRE DE CRÉATION — PROTÉGÉ À VIE (IMPOSSIBLE À CONFONDRE AVEC UN SLUG)
    #[Route('/profile/create', name: 'profile_form')]
    public function form(): Response
    {
        return $this->render('profile/form.html.twig');
    }

    // TRAITEMENT DU FORMULAIRE
    #[Route('/profile/generate', name: 'profile_generate', methods: ['POST'])]
    public function generate(Request $request, SluggerInterface $slugger): Response
    {
        $name         = trim($request->request->get('name') ?? '');
        $specialty    = $request->request->get('specialty');
        $education    = array_filter(array_map('trim', explode("\n", $request->request->get('education', ''))));
        $experience   = array_filter(array_map('trim', explode("\n", $request->request->get('experience', ''))));
        $address      = trim($request->request->get('address', ''));
        $inPersonPrice= $request->request->get('inPersonPrice');
        $onlinePrice  = $request->request->get('onlinePrice');
        $phone        = trim(($request->request->get('countryCode') ?: '') . ' ' . ($request->request->get('phone') ?: ''));
        $email        = trim($request->request->get('email') ?? '');

        $allowed = ['baby_sitter', 'dames_accompagnement', 'infirmier', 'kine', 'psychologues'];
        if (!in_array($specialty, $allowed) || empty($name) || empty($email)) {
            $this->addFlash('error', 'Veuillez remplir tous les champs obligatoires.');
            return $this->redirectToRoute('profile_form');
        }

        // Upload photo
        $photoFilename = null;
        $photoFile = $request->files->get('profilePhoto');
        if ($photoFile && $photoFile->isValid()) {
            $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $slugger->slug($originalFilename);
            $newFilename = $safeFilename.'-'.uniqid().'.'.$photoFile->guessExtension();

            try {
                $photoFile->move($this->getParameter('photos_directory'), $newFilename);
                $photoFilename = $newFilename;
            } catch (FileException) {
                $this->addFlash('error', 'Erreur lors de l\'upload de la photo.');
            }
        }

        // Création du Professional
        $professional = new Professional();
        $professional
            ->setName($name)
            ->setSpecialties([$specialty])
            ->setEducation($education)
            ->setExperience($experience)
            ->setAddress($address)
            ->setInPersonPrice($inPersonPrice)
            ->setOnlinePrice($onlinePrice)
            ->setPhone($phone)
            ->setEmail($email)
            ->setPhotoFilename($photoFilename);

        $this->em->persist($professional);
        $this->em->flush();

        // Création de l'entité spécifique
        $entity = match ($specialty) {
    'psychologues' => (new Psychologues())
        ->setProfessional($professional)  // ← LA LIGNE MAGIQUE
        ->setNom($name)
        ->setEmail($email)
        ->setTelephone($phone)
        ->setAddress($address)
        ->setInPersonPrice($inPersonPrice)
        ->setOnlinePrice($onlinePrice)
        ->setSpecialty('Psychologie clinique')
        ->setExperience(implode("\n", $experience))
        ->setTitle('Dr.')
        ->setIsActive(true),

    'kine' => (new Kine())
        ->setProfessional($professional)
        ->setNom($name)
        ->setEmail($email)
        ->setTelephone($phone)
        ->setAddress($address)
        ->setInPersonPrice($inPersonPrice)
        ->setOnlinePrice($onlinePrice),

    'infirmier' => (new Infirmier())
        ->setProfessional($professional)
        ->setNom($name)
        ->setEmail($email)
        ->setTelephone($phone)
        ->setAddress($address)
        ->setInPersonPrice($inPersonPrice)
        ->setOnlinePrice($onlinePrice)
        ->setExperience(count($experience)),

    'baby_sitter' => (new Baby_sitters())
        ->setProfessional($professional)
        ->setNom($name)
        ->setEmail($email)
        ->setTelephone($phone)
        ->setAddress($address)
        ->setInPersonPrice($inPersonPrice)
        ->setFormationSecourisme(false),

    'dames_accompagnement' => (new Dames_accompagnement())
        ->setProfessional($professional)
        ->setNom($name)
        ->setEmail($email)
        ->setTelephone($phone)
        ->setAddress($address)
        ->setInPersonPrice($inPersonPrice)
        ->setAide_mobilite(false),

    default => null,
};

if ($entity) {
    if ($photoFilename) {
        $entity->setPhotoFilename($photoFilename);
    }
    $this->em->persist($entity);
    $this->em->flush();
}

        $request->getSession()->set('profile_id', $professional->getId());
        $this->addFlash('success', 'Profil créé avec succès !');
        return $this->redirectToRoute('profile_preview');
    }

    // APERÇU
    #[Route('/profile/preview', name: 'profile_preview')]
    public function preview(Request $request): Response
    {
        $profileId = $request->getSession()->get('profile_id');
        if (!$profileId) return $this->redirectToRoute('profile_form');

        $professional = $this->professionalRepo->find($profileId);
        if (!$professional) return $this->redirectToRoute('profile_form');

        $specific = $this->getSpecificEntity($professional->getName(), $professional->getSpecialties()[0] ?? null);
        $data = $this->buildProfileData($professional, $specific);

        return $this->render('profile/preview.html.twig', [
            'profile' => $data,
            'profileType' => $this->calculateProfileType($data),
        ]);
    }

    // SAUVEGARDER LE PROFIL
    #[Route('/profile/save', name: 'profile_save', methods: ['POST'])]
    public function saveProfile(Request $request): Response
    {
        $profileId = $request->getSession()->get('profile_id');
        if (!$profileId) return $this->redirectToRoute('profile_form');

        $professional = $this->professionalRepo->find($profileId);
        if (!$professional) return $this->redirectToRoute('profile_form');

        $specialty = $professional->getSpecialties()[0] ?? 'default';
        $saved = $request->getSession()->get('saved_profile_ids', []);
        if (!in_array($profileId, $saved)) {
            $saved[] = $profileId;
            $request->getSession()->set('saved_profile_ids', $saved);
        }

        $request->getSession()->remove('profile_id');
        $this->addFlash('success', 'Profil sauvegardé !');

        return match ($specialty) {
            'psychologues'         => $this->redirectToRoute('specialty_psychologues'),
            'kine'                 => $this->redirectToRoute('specialty_kine'),
            'infirmier'            => $this->redirectToRoute('specialty_infirmier'),
            'baby_sitter'          => $this->redirectToRoute('specialty_babysitter'),
            'dames_accompagnement' => $this->redirectToRoute('specialty_dames'),
            default                => $this->redirectToRoute('saved_professionals'),
        };
    }

    // PROFILS SAUVEGARDÉS
    #[Route('/saved/professionals', name: 'saved_professionals')]
    public function savedProfessionals(Request $request): Response
    {
        $savedIds = $request->getSession()->get('saved_profile_ids', []);
        $profiles = $this->professionalRepo->findBy(['id' => $savedIds]);

        return $this->render('psycho/saved_professionals.html.twig', [
            'savedProfiles' => array_map(fn($p) => $this->buildProfileData($p, $this->getSpecificEntity($p->getName(), $p->getSpecialties()[0] ?? null)), $profiles)
        ]);
    }

    // VOIR PAR ID
    #[Route('/profile/view/{profileId}', name: 'profile_view')]
    public function viewProfile(int $profileId): Response
    {
        $professional = $this->professionalRepo->find($profileId);
        if (!$professional) throw $this->createNotFoundException('Profil non trouvé');

        $specific = $this->getSpecificEntity($professional->getName(), $professional->getSpecialties()[0] ?? null);
        return $this->render('profile/profile_view.html.twig', ['profile' => $this->buildProfileData($professional, $specific)]);
    }

    // DERNIÈRE ROUTE : PAR SLUG (TOUJOURS EN TOUT DERNIER !)
    #[Route('/profile/{slug}', name: 'profile_by_slug', requirements: ['slug' => '[a-z]+-[a-z]+-\d+[a-z0-9\-]*'])]
    public function profileBySlug(string $slug): Response
    {
        $professional = $this->professionalRepo->findOneBy(['slug' => $slug]);
        if (!$professional) {
            throw $this->createNotFoundException('Profil non trouvé : ' . $slug);
        }

        $specific = $this->getSpecificEntity($professional->getName(), $professional->getSpecialties()[0] ?? null);
        return $this->render('profile/profile_view.html.twig', ['profile' => $this->buildProfileData($professional, $specific)]);
    }

    // UTILITAIRES
    private function getSpecificEntity(string $name, ?string $specialty)
    {
        return match ($specialty) {
            'psychologues'         => $this->psychologueRepo->findOneBy(['nom' => $name]),
            'baby_sitter'          => $this->babySitterRepo->findOneBy(['nom' => $name]),
            'infirmier'            => $this->infirmierRepo->findOneBy(['nom' => $name]),
            'kine'                 => $this->kineRepo->findOneBy(['nom' => $name]),
            'dames_accompagnement' => $this->dameRepo->findOneBy(['nom' => $name]),
            default                => null,
        };
    }

   private function getPrice($entity, string $type): ?string
{
    // Pour les baby-sitters : on retourne uniquement le prix en présentiel (pas de online)
    if ($entity instanceof \App\Entity\Baby_sitters) {
        return $type === 'inPerson' ? $entity->getInPersonPrice() : null;
    }

    // Pour toutes les autres entités (kiné, psy, infirmier, etc.) qui ont potentiellement les deux
    return $type === 'inPerson'
        ? $entity?->getInPersonPrice()
        : $entity?->getOnlinePrice();
}

    private function calculateProfileType(array $data): string
    {
        $type = count($data['specialties'] ?? []) >= 2 ? 'Spécialiste' : 'Débutant';
        if (count($data['experience'] ?? []) > 5) $type = 'Senior ' . $type;
        return $type;
    }

    private function buildProfileData(Professional $pro, $specific): array
    {
        return [
            'id'            => $pro->getId(),
            'name'          => $pro->getName(),
            'specialties'   => $pro->getSpecialties(),
            'education'     => $pro->getEducation(),
            'experience'    => $pro->getExperience(),
            'address'       => $specific?->getAddress() ?? $pro->getAddress(),
            'inPersonPrice' => $this->getPrice($specific, 'inPerson') ?? $pro->getInPersonPrice(),
            'onlinePrice'   => $this->getPrice($specific, 'online') ?? $pro->getOnlinePrice(),
            'phone'         => $pro->getPhone(),
            'email'         => $pro->getEmail(),
            'photoFilename' => $pro->getPhotoFilename(),
            'title'         => $specific?->getTitle() ?? null,
            'isActive'      => $specific?->isActive() ?? true,
        ];
    }
}