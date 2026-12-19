<?php
/**
 * Compensation-calculator configs (data only).
 *
 * Each entry drives template-parts/comp-calculator.php + js/comp-calc.js and is
 * created as an SEO page by din-comp-calc-pages.php. Figures are indicative
 * general-damages guides (Judicial College Guidelines / the relevant fixed
 * tariff) — shown with a disclaimer, never as a quote.
 *
 * @package Din_Solicitors
 */

defined( 'ABSPATH' ) || exit;

/** All calculator configs, keyed by page slug. */
function dinsolicitors_comp_calc_configs() {
	$rel = array(
		'aw'  => array( '/whiplash-compensation-calculator/', 'Whiplash calculator' ),
		'wl'  => array( '/whiplash-compensation-calculator/', 'Whiplash calculator' ),
		'ci'  => array( '/criminal-injury-compensation-calculator/', 'Criminal injury (CICA) calculator' ),
		'car' => array( '/car-accident-compensation-calculator/', 'Car accident calculator' ),
		'dog' => array( '/dog-bite-compensation-calculator/', 'Dog bite calculator' ),
		'hl'  => array( '/hearing-loss-compensation-calculator/', 'Hearing loss calculator' ),
		'work'=> array( '/accident-at-work-compensation-calculator/', 'Accident at work calculator' ),
		'pi'  => array( '/personal-injury-claim-calculator/', 'Personal injury calculator' ),
	);

	$recovery = array(
		'key'  => 'recovery',
		'q'    => 'How is your recovery going?',
		'opts' => array(
			array( 'l' => 'Fully recovered within a few months', 'mult' => 0.85 ),
			array( 'l' => 'Still recovering (up to ~18 months)', 'mult' => 1.0 ),
			array( 'l' => 'Ongoing or permanent effects', 'mult' => 1.25 ),
		),
	);
	$losses = array(
		'key'  => 'losses',
		'q'    => 'Have you had financial losses (earnings, treatment, care)?',
		'help' => 'These "special damages" are claimed on top of the injury award.',
		'opts' => array(
			array( 'l' => 'No real financial loss', 'add' => 0 ),
			array( 'l' => 'Some — under £2,000', 'add' => 1000 ),
			array( 'l' => 'Significant — £2,000 or more', 'add' => 6000 ),
		),
	);

	$c = array();

	/* 1) Accident at work — 880/mo, KD36 */
	$c['accident-at-work-compensation-calculator'] = array(
		'eyebrow' => 'Free calculator',
		'h1'      => 'Accident at Work Compensation Calculator',
		'lede'    => 'Injured at work through no fault of your own? Get a free, instant guide to what your accident at work claim could be worth — then let a specialist confirm it.',
		'ls_id'   => 'accident-at-work-calculator',
		'source'  => 'accident-at-work-compensation-calculator',
		'service_url' => '/services/personal-injury/accident-at-work/',
		'service_label' => 'accident at work claims',
		'how_h2'  => 'How accident at work compensation is worked out',
		'how_p'   => array(
			'Your compensation has two parts. <strong>General damages</strong> cover the injury itself — the pain, suffering and how it affects your life — and are valued using the <strong>Judicial College Guidelines</strong> and comparable past cases. <strong>Special damages</strong> cover your financial losses: lost earnings, treatment, care, travel and equipment.',
			'Your employer has a legal duty to keep you safe at work. If they breached that duty — an unsafe system of work, faulty equipment, no training or inadequate PPE — and you were hurt as a result, you can usually claim on a No Win No Fee basis.',
		),
		'steps'   => array(
			array( 'key' => 'injury', 'q' => 'How serious is your injury?', 'help' => 'Pick the closest match — a solicitor will refine it.', 'opts' => array(
				array( 'l' => 'Minor', 'sub' => 'Soft-tissue, cuts, sprains — full recovery expected', 'lo' => 1000, 'hi' => 4000 ),
				array( 'l' => 'Moderate', 'sub' => 'Fracture or injury with recovery over months', 'lo' => 4000, 'hi' => 15000 ),
				array( 'l' => 'Serious', 'sub' => 'Surgery or lasting effects', 'lo' => 15000, 'hi' => 50000 ),
				array( 'l' => 'Severe', 'sub' => 'Permanent disability or life-changing', 'lo' => 50000, 'hi' => 150000 ),
			) ),
			$recovery,
			array( 'key' => 'losses', 'q' => 'How much time have you had off work?', 'opts' => array(
				array( 'l' => 'None, or a few days', 'add' => 0 ),
				array( 'l' => 'Up to a month', 'add' => 900 ),
				array( 'l' => '1–6 months', 'add' => 5000 ),
				array( 'l' => '6+ months or unable to return', 'add' => 14000 ),
			) ),
		),
		'faqs'    => array(
			array( 'How much compensation for an accident at work?', 'It depends on the injury and its impact. Awards for the injury itself follow the Judicial College Guidelines — from around £1,000 for minor injuries to £50,000+ for serious ones — plus your financial losses such as lost earnings and treatment. Our free assessment gives you an accurate, personalised figure.' ),
			array( 'Can I be sacked for claiming against my employer?', 'It is unlawful to dismiss or treat you unfairly for making a genuine personal injury claim. Your claim is against your employer’s insurance, not their pocket, and we’ll advise you on your protections throughout.' ),
			array( 'What if the accident was partly my fault?', 'You may still claim. Compensation can be reduced for "contributory negligence" to reflect your share, but a partial fault rarely stops a valid claim. It’s worth checking with us for free.' ),
			array( 'Is there a time limit?', 'Usually three years from the date of the accident (or from when you realised your injury was work-related). Some exceptions apply, so contact us as early as you can.' ),
		),
		'related' => array( $rel['wl'], $rel['car'], $rel['pi'] ),
		'rm_t'    => 'Accident at Work Compensation Calculator | Free Estimate',
		'rm_d'    => 'Free accident at work compensation calculator. Estimate what your workplace injury claim could be worth in under a minute — No Win No Fee, England & Wales.',
		'rm_k'    => 'accident at work compensation calculator',
	);

	/* 2) Whiplash — 720/mo, KD20 (2021 tariff) */
	$c['whiplash-compensation-calculator'] = array(
		'eyebrow' => 'Free calculator',
		'h1'      => 'Whiplash Compensation Calculator',
		'lede'    => 'Since the 2021 whiplash reforms, most road-traffic whiplash is paid on a fixed tariff. See what yours could be worth — and what you can claim on top.',
		'ls_id'   => 'whiplash-calculator',
		'source'  => 'whiplash-compensation-calculator',
		'service_url' => '/services/personal-injury/road-traffic-accident/whiplash-claim/',
		'service_label' => 'whiplash claims',
		'how_h2'  => 'How whiplash compensation is calculated now',
		'how_p'   => array(
			'Since May 2021, whiplash injuries from road-traffic accidents in England & Wales are valued on a <strong>fixed government tariff</strong> based on how long your symptoms last — from around £240 (up to 3 months) to £4,215 (19–24 months). A modest uplift can apply in exceptional cases.',
			'Importantly, the tariff only covers the whiplash itself. If you also suffered other injuries (back, shoulder, psychological), or had financial losses like lost earnings or treatment, those are claimed <strong>on top</strong> of the tariff. That’s why a quick chat is worth it.',
		),
		'result_note' => 'Based on the 2021 whiplash tariff for road-traffic injuries, plus an allowance for any additional injuries and losses. Not a quote — a solicitor will confirm your exact entitlement (including anything claimable outside the tariff) for free.',
		'steps'   => array(
			array( 'key' => 'duration', 'q' => 'How long have your whiplash symptoms lasted (or are expected to)?', 'opts' => array(
				array( 'l' => 'Up to 3 months', 'lo' => 240, 'hi' => 260 ),
				array( 'l' => '4–6 months', 'lo' => 495, 'hi' => 520 ),
				array( 'l' => '7–9 months', 'lo' => 840, 'hi' => 870 ),
				array( 'l' => '10–12 months', 'lo' => 1320, 'hi' => 1360 ),
				array( 'l' => '13–18 months', 'lo' => 2040, 'hi' => 3100 ),
				array( 'l' => '19–24 months', 'lo' => 4215, 'hi' => 4345 ),
			) ),
			array( 'key' => 'extra', 'q' => 'Did you suffer any other injuries besides whiplash?', 'help' => 'Other injuries are valued outside the tariff — often worth more.', 'opts' => array(
				array( 'l' => 'Whiplash only', 'add' => 0 ),
				array( 'l' => 'A minor additional injury', 'add' => 1200 ),
				array( 'l' => 'A significant injury (e.g. back, shoulder, psychological)', 'add' => 4500 ),
			) ),
			array( 'key' => 'losses', 'q' => 'Any financial losses (lost earnings, treatment)?', 'opts' => array(
				array( 'l' => 'No', 'add' => 0 ),
				array( 'l' => 'Some — under £1,000', 'add' => 600 ),
				array( 'l' => 'Significant — £1,000+', 'add' => 3000 ),
			) ),
		),
		'faqs'    => array(
			array( 'How much is a whiplash claim worth in 2026?', 'For road-traffic whiplash the amount is set by the 2021 tariff and depends on how long symptoms last — roughly £240 (up to 3 months) up to £4,215 (up to 2 years). Additional injuries and financial losses are claimed on top, so many claims are worth more than the tariff alone.' ),
			array( 'Can I claim more than the whiplash tariff?', 'Yes — the tariff only covers the whiplash. Other injuries, psychological harm and financial losses (lost earnings, treatment, care) are valued separately and added to your claim. We’ll make sure nothing you’re entitled to is missed.' ),
			array( 'Do I need a medical report?', 'For whiplash claims a medical report (usually via MedCo) is required to confirm your injury and recovery. We arrange this as part of your claim.' ),
			array( 'Is there a time limit to claim?', 'Generally three years from the date of the accident. It’s best to start early while the details are fresh — contact us for a free check.' ),
		),
		'related' => array( $rel['car'], $rel['work'], $rel['pi'] ),
		'rm_t'    => 'Whiplash Compensation Calculator | Free 2026 Estimate',
		'rm_d'    => 'Free whiplash compensation calculator. See what your whiplash claim could be worth under the 2021 tariff — plus what you can claim on top. No Win No Fee, England & Wales.',
		'rm_k'    => 'whiplash compensation calculator',
	);

	/* 3) Criminal injury / CICA — 720+480/mo, KD7-9 */
	$c['criminal-injury-compensation-calculator'] = array(
		'eyebrow' => 'Free calculator',
		'h1'      => 'Criminal Injury (CICA) Compensation Calculator',
		'lede'    => 'Hurt as an innocent victim of a violent crime? Get a free guide to what a CICA criminal injury claim could be worth — and check if you’re eligible.',
		'ls_id'   => 'criminal-injury-calculator',
		'source'  => 'criminal-injury-compensation-calculator',
		'service_url' => '/services/personal-injury/criminal-injury/',
		'service_label' => 'criminal injury claims',
		'how_h2'  => 'How CICA criminal injury compensation works',
		'how_p'   => array(
			'Compensation for victims of violent crime is paid through the <strong>Criminal Injuries Compensation Authority (CICA)</strong> under a fixed <strong>tariff</strong> — set amounts for each type of injury, from around £1,000 to £250,000+ for the most serious. Where you have more than one injury, the tariff pays the highest in full plus a proportion of the others.',
			'You may also recover <strong>lost earnings</strong> and special expenses if you’re unable to work for more than 28 weeks. Strict rules apply, so it pays to get advice — we guide victims through the whole process.',
		),
		'result_note' => 'Based on the CICA tariff of injuries. Actual awards depend on your medical evidence and eligibility. Not a quote — we’ll confirm what you can claim for free.',
		'steps'   => array(
			array( 'key' => 'injury', 'q' => 'How serious were your injuries?', 'opts' => array(
				array( 'l' => 'Minor', 'sub' => 'Multiple minor injuries, sprains, bruising', 'lo' => 1000, 'hi' => 3500 ),
				array( 'l' => 'Moderate', 'sub' => 'Fractures, significant injury', 'lo' => 3500, 'hi' => 13500 ),
				array( 'l' => 'Serious', 'sub' => 'Permanent injury, scarring, loss of function', 'lo' => 13500, 'hi' => 44000 ),
				array( 'l' => 'Very serious', 'sub' => 'Life-changing (e.g. brain, paralysis, loss of sight)', 'lo' => 44000, 'hi' => 175000 ),
			) ),
			array( 'key' => 'mental', 'q' => 'Did you suffer a disabling mental injury (e.g. PTSD)?', 'opts' => array(
				array( 'l' => 'No', 'add' => 0 ),
				array( 'l' => 'Moderate, improving', 'add' => 3000 ),
				array( 'l' => 'Serious or long-term', 'add' => 13000 ),
			) ),
			array( 'key' => 'earnings', 'q' => 'Have you been unable to work for more than 28 weeks?', 'opts' => array(
				array( 'l' => 'No', 'add' => 0 ),
				array( 'l' => 'Yes, for a time', 'add' => 4000 ),
				array( 'l' => 'Yes, long-term / ongoing', 'add' => 12000 ),
			) ),
		),
		'elig_h2' => 'Are you eligible to claim from CICA?',
		'elig'    => array(
			'You were an innocent victim of a violent crime in England or Wales.',
			'You <strong>reported the crime to the police</strong> as soon as reasonably possible.',
			'You apply within <strong>two years</strong> of the incident (extensions apply for children and exceptional cases).',
			'You co-operate with the police and CICA. Certain unspent criminal convictions can affect an award.',
		),
		'faqs'    => array(
			array( 'What is a CICA claim?', 'CICA — the Criminal Injuries Compensation Authority — is a government scheme that compensates innocent victims of violent crime, even if the attacker was never caught or convicted. Awards follow a fixed tariff based on your injuries. We act for claimants across England & Wales.' ),
			array( 'Do I need to report the crime to the police?', 'Yes. To be eligible you must have reported the incident to the police as soon as reasonably practicable and co-operated with any investigation. We can help if you’re unsure whether your report qualifies.' ),
			array( 'How long do I have to claim?', 'Usually two years from the date of the incident, though this can be extended for children or where it wasn’t reasonable to apply sooner (for example, historic abuse). Contact us for a free eligibility check.' ),
			array( 'Do I need a solicitor for a CICA claim?', 'You can apply yourself, but CICA claims are often undervalued or refused on technicalities. We make sure your injuries are properly evidenced and valued, and we handle the appeals process if needed.' ),
		),
		'related' => array( $rel['pi'], $rel['work'], $rel['car'] ),
		'rm_t'    => 'Criminal Injury (CICA) Compensation Calculator | Free',
		'rm_d'    => 'Free CICA criminal injury compensation calculator. Estimate what your criminal injury claim could be worth and check your eligibility. No Win No Fee, England & Wales.',
		'rm_k'    => 'criminal injury compensation calculator',
	);

	/* 4) Car accident / RTA — 590/mo, KD15 */
	$c['car-accident-compensation-calculator'] = array(
		'eyebrow' => 'Free calculator',
		'h1'      => 'Car Accident Compensation Calculator',
		'lede'    => 'In a car accident that wasn’t your fault? Get a free, instant guide to what your claim could be worth — for your injuries, your vehicle and your losses.',
		'ls_id'   => 'car-accident-calculator',
		'source'  => 'car-accident-compensation-calculator',
		'service_url' => '/services/personal-injury/road-traffic-accident/car-accident-claim/',
		'service_label' => 'car accident claims',
		'how_h2'  => 'How car accident compensation is calculated',
		'how_p'   => array(
			'Your claim is made up of <strong>general damages</strong> for your injuries (valued by the Judicial College Guidelines, or the fixed whiplash tariff for minor soft-tissue neck injuries) and <strong>special damages</strong> for your financial losses — vehicle repairs, hire, lost earnings, treatment and travel.',
			'Since the 2021 reforms, minor whiplash from road-traffic accidents is paid on a fixed tariff. More serious injuries — fractures, psychological harm, life-changing injuries — are valued individually and are usually worth considerably more.',
		),
		'steps'   => array(
			array( 'key' => 'injury', 'q' => 'What best describes your injuries?', 'opts' => array(
				array( 'l' => 'Whiplash / soft-tissue only', 'sub' => 'Paid on the fixed 2021 tariff', 'lo' => 240, 'hi' => 4215 ),
				array( 'l' => 'A fracture or moderate injury', 'lo' => 5000, 'hi' => 25000 ),
				array( 'l' => 'Serious or multiple injuries', 'lo' => 25000, 'hi' => 100000 ),
				array( 'l' => 'Severe, life-changing injuries', 'lo' => 100000, 'hi' => 400000 ),
			) ),
			$recovery,
			array( 'key' => 'losses', 'q' => 'What financial losses have you had?', 'help' => 'Vehicle damage, hire, lost earnings, treatment.', 'opts' => array(
				array( 'l' => 'Little or none', 'add' => 0 ),
				array( 'l' => 'Some — under £2,000', 'add' => 1200 ),
				array( 'l' => 'Significant — £2,000+', 'add' => 7000 ),
			) ),
		),
		'faqs'    => array(
			array( 'How much compensation for a car accident?', 'It depends on your injuries and losses. Minor whiplash follows the fixed 2021 tariff (around £240–£4,215), while fractures and more serious injuries are valued individually and can be worth tens of thousands, plus your vehicle and financial losses on top.' ),
			array( 'Can I claim if I was a passenger?', 'Yes. Passengers are almost always entitled to claim, whichever driver was at fault — including a friend or family member, as the claim is met by their insurer.' ),
			array( 'What if the other driver was uninsured or fled?', 'You can still claim through the Motor Insurers’ Bureau (MIB), which compensates victims of uninsured and untraced drivers. We handle MIB claims regularly.' ),
			array( 'How long do I have to claim?', 'Generally three years from the date of the accident. For children, the three years runs from their 18th birthday. Contact us early for the best outcome.' ),
		),
		'related' => array( $rel['wl'], $rel['work'], $rel['pi'] ),
		'rm_t'    => 'Car Accident Compensation Calculator | Free Estimate',
		'rm_d'    => 'Free car accident compensation calculator. Estimate what your car accident claim could be worth — injuries, vehicle and losses. No Win No Fee, England & Wales.',
		'rm_k'    => 'car accident compensation calculator',
	);

	/* 5) Dog bite — 590/mo, KD7 */
	$c['dog-bite-compensation-calculator'] = array(
		'eyebrow' => 'Free calculator',
		'h1'      => 'Dog Bite Compensation Calculator',
		'lede'    => 'Bitten or injured by someone else’s dog? Get a free, instant guide to what your dog bite claim could be worth — including scarring and psychological harm.',
		'ls_id'   => 'dog-bite-calculator',
		'source'  => 'dog-bite-compensation-calculator',
		'service_url' => '/services/personal-injury/specialist-injury/dog-bite-injury-claim/',
		'service_label' => 'dog bite claims',
		'how_h2'  => 'How dog bite compensation is calculated',
		'how_p'   => array(
			'Dog bite awards use the <strong>Judicial College Guidelines</strong> and consider the injury, any permanent <strong>scarring</strong> (especially to the face or hands), and any <strong>psychological effects</strong> such as anxiety or a fear of dogs. Your financial losses — treatment, lost earnings, care — are added on top.',
			'Under the <strong>Animals Act 1971</strong>, a dog’s keeper can be strictly liable for injuries their dog causes, and owners also owe a duty to control their animal. That often makes dog bite claims more straightforward than people expect.',
		),
		'steps'   => array(
			array( 'key' => 'severity', 'q' => 'How serious was the injury?', 'opts' => array(
				array( 'l' => 'Minor', 'sub' => 'Healed with no lasting scar', 'lo' => 1000, 'hi' => 3000 ),
				array( 'l' => 'Moderate', 'sub' => 'Puncture wounds or some scarring', 'lo' => 3000, 'hi' => 12000 ),
				array( 'l' => 'Serious', 'sub' => 'Significant scarring or nerve/tissue damage', 'lo' => 12000, 'hi' => 40000 ),
				array( 'l' => 'Severe', 'sub' => 'Permanent disfigurement or disability', 'lo' => 40000, 'hi' => 100000 ),
			) ),
			array( 'key' => 'scarring', 'q' => 'Where is any scarring?', 'opts' => array(
				array( 'l' => 'No visible scarring', 'mult' => 1.0 ),
				array( 'l' => 'Scarring on the body', 'mult' => 1.15 ),
				array( 'l' => 'Scarring on the face or hands', 'mult' => 1.3 ),
			) ),
			array( 'key' => 'psych', 'q' => 'Any psychological effects or financial losses?', 'opts' => array(
				array( 'l' => 'None', 'add' => 0 ),
				array( 'l' => 'Some anxiety / minor losses', 'add' => 2500 ),
				array( 'l' => 'Significant — e.g. PTSD, lost earnings', 'add' => 8000 ),
			) ),
		),
		'faqs'    => array(
			array( 'How much compensation for a dog bite?', 'It depends on the injury, any permanent scarring and any psychological harm. Minor bites may be worth a few thousand pounds; serious injuries with facial scarring or nerve damage can be worth tens of thousands, plus your financial losses.' ),
			array( 'Who is liable for a dog bite?', 'Usually the dog’s owner or keeper. Under the Animals Act 1971 a keeper can be strictly liable, and owners must keep their dog under control. We identify who is responsible and whether they’re insured.' ),
			array( 'Can I claim if a child was bitten?', 'Yes. A claim can be brought on a child’s behalf by a parent or guardian, and the time limit doesn’t start until the child turns 18 — so there’s usually plenty of time.' ),
			array( 'What if I knew the dog or its owner?', 'You can still claim — the claim is met by the owner’s home insurance in most cases, not out of their own pocket. It needn’t affect your relationship, and we handle these situations sensitively.' ),
		),
		'related' => array( $rel['pi'], $rel['work'], $rel['ci'] ),
		'rm_t'    => 'Dog Bite Compensation Calculator | Free Estimate',
		'rm_d'    => 'Free dog bite compensation calculator. Estimate what your dog bite injury claim could be worth — scarring, injury and psychological harm. No Win No Fee, England & Wales.',
		'rm_k'    => 'dog bite compensation calculator',
	);

	/* 6) Hearing loss — 390/mo, KD6 */
	$c['hearing-loss-compensation-calculator'] = array(
		'eyebrow' => 'Free calculator',
		'h1'      => 'Hearing Loss Compensation Calculator',
		'lede'    => 'Industrial deafness, noise-induced hearing loss or tinnitus from work or the forces? Get a free, instant guide to what your hearing loss claim could be worth — then let a specialist confirm it.',
		'ls_id'   => 'hearing-loss-calculator',
		'source'  => 'hearing-loss-compensation-calculator',
		'service_url' => '/services/personal-injury/accident-at-work/',
		'service_label' => 'accident at work and industrial disease claims',
		'how_h2'  => 'How hearing loss and tinnitus compensation is calculated',
		'how_p'   => array(
			'An <strong>industrial deafness claim</strong> is valued using the <strong>Judicial College Guidelines</strong>. The award turns on how much hearing you have lost, whether one or both ears are affected, and whether you also have tinnitus. Mild noise-induced hearing loss starts at a few thousand pounds; total deafness in both ears can exceed £100,000.',
			'<strong>Tinnitus compensation</strong> is assessed alongside the hearing loss itself. Persistent ringing that disturbs your sleep or concentration is valued separately and added to the award — which is why constant tinnitus can be worth considerably more than mild, occasional ringing.',
			'On top of the injury itself you can claim your financial losses: hearing aids and their replacement, medical costs, travel, and any lost earnings if your hearing has affected your work.',
			'A <strong>noise induced hearing loss claim</strong> is usually brought against a former employer who exposed you to damaging noise without adequate protection. Crucially, the three-year time limit runs from when you first realised your hearing loss was noise-related — not from when the exposure happened — so decades-old exposure is very often still claimable.',
		),
		'steps'   => array(
			array( 'key' => 'severity', 'q' => 'How does your hearing loss affect you day to day?', 'opts' => array(
				array( 'l' => 'I mishear in noisy places, or have mild ringing', 'lo' => 7000, 'hi' => 14000 ),
				array( 'l' => 'I struggle to follow conversation and turn the TV up louder than others', 'lo' => 14000, 'hi' => 30000 ),
				array( 'l' => 'I rely on hearing aids, or have lost most hearing in one ear', 'lo' => 30000, 'hi' => 45000 ),
				array( 'l' => 'Severe or total hearing loss in both ears', 'lo' => 45000, 'hi' => 110000 ),
			) ),
			array( 'key' => 'tinnitus', 'q' => 'Do you also have tinnitus (ringing or buzzing in the ears)?', 'opts' => array(
				array( 'l' => 'No tinnitus', 'add' => 0 ),
				array( 'l' => 'Occasional ringing', 'add' => 3000 ),
				array( 'l' => 'Constant — it affects my sleep or concentration', 'add' => 8000 ),
			) ),
			array( 'key' => 'exposure', 'q' => 'Where were you exposed to the noise?', 'opts' => array(
				array( 'l' => 'Factory, engineering or manufacturing', 'add' => 0 ),
				array( 'l' => 'Construction, roadworks or shipbuilding', 'add' => 0 ),
				array( 'l' => 'Armed forces', 'add' => 0 ),
				array( 'l' => 'Music, entertainment or another loud workplace', 'add' => 0 ),
			) ),
			array( 'key' => 'losses', 'q' => 'Do you need hearing aids, or have you lost income?', 'opts' => array(
				array( 'l' => 'Neither', 'add' => 0 ),
				array( 'l' => 'Hearing aids or medical costs', 'add' => 1500 ),
				array( 'l' => 'Lost earnings, or I had to change job', 'add' => 6000 ),
			) ),
		),
		'result_note' => 'A guide only, based on the Judicial College Guidelines. Your actual award depends on an audiogram and a medical expert’s report — and any age-related hearing loss is separated out. A specialist will confirm the realistic value of your claim for free.',
		'elig_h2' => 'Do I have an industrial deafness claim?',
		'elig'    => array(
			'You were <strong>exposed to loud noise at work</strong> — machinery, power tools, engines, gunfire or loud music — without adequate hearing protection.',
			'You have <strong>noticed hearing loss or tinnitus</strong>, even if it came on gradually over many years.',
			'It is <strong>within three years of you realising</strong> the damage was noise-related — not three years from the exposure, so old jobs still count.',
			'Your former employer has <strong>closed down</strong> — that is not a barrier. These claims are met by the insurer who covered them at the time, and we trace them for you.',
			'You served in the <strong>armed forces</strong> — military hearing loss is claimed through a separate route, and we handle those too.',
		),
		'faqs'    => array(
			array( 'How much compensation will I get for industrial deafness?', 'It depends on how much hearing you have lost, whether one or both ears are affected and whether you have tinnitus. Mild noise-induced hearing loss is typically worth several thousand pounds; severe or total loss in both ears can be worth £45,000–£110,000 or more, plus hearing aids, medical costs and any lost earnings.' ),
			array( 'How much is tinnitus compensation worth?', 'Tinnitus is valued alongside your hearing loss rather than on its own. Mild, occasional ringing adds a modest amount; constant tinnitus that disturbs your sleep or concentration is valued significantly higher. If you have tinnitus without measurable hearing loss you may still have a claim — it is worth a free check.' ),
			array( 'Can I claim if the company I worked for no longer exists?', 'Yes. Industrial deafness claims are paid by the employer’s liability insurer that covered the company at the time, not by the company itself. We trace the correct historic insurer for you, and a business having closed is not a barrier to claiming.' ),
			array( 'Is there a time limit for a noise induced hearing loss claim?', 'Usually three years — but it runs from the date you first knew (or reasonably should have known) that your hearing loss was caused by noise, not from when you were exposed. That is why people who left a noisy job decades ago can often still bring a claim. Get it checked rather than assuming you are out of time.' ),
			array( 'How is noise-induced hearing loss proven?', 'A hearing test (audiogram) shows the distinctive pattern of noise damage, typically a “notch” at around 4kHz. A medical expert then reports on the cause and separates any age-related loss from the noise-related loss. We arrange all of this as part of your claim.' ),
			array( 'Will age-related hearing loss reduce my claim?', 'Some hearing loss is a normal part of ageing, and the medical expert will separate that from the damage caused by noise. Your compensation reflects the noise-related portion — which is precisely why an expert audiogram matters rather than a rough estimate.' ),
			array( 'Do I have to pay anything upfront?', 'No. Suitable hearing loss claims are run on a No Win No Fee basis — nothing to pay upfront and nothing to pay us if the claim does not succeed. The terms are agreed with you in writing before any work begins.' ),
		),
		'related' => array( $rel['work'], $rel['pi'], $rel['ci'] ),
		'rm_t'    => 'Hearing Loss & Industrial Deafness Compensation Calculator | Free Estimate',
		'rm_d'    => 'Free hearing loss compensation calculator. Estimate what your industrial deafness, noise-induced hearing loss or tinnitus claim could be worth. No Win No Fee, England & Wales.',
		'rm_k'    => 'hearing loss compensation calculator',
	);

	// Attach the shared "losses" step where not overridden already (car/work define their own).
	return $c;
}

/** Get one calculator config by slug. */
function dinsolicitors_comp_calc_config( $slug ) {
	$all = dinsolicitors_comp_calc_configs();
	return isset( $all[ $slug ] ) ? $all[ $slug ] : null;
}
