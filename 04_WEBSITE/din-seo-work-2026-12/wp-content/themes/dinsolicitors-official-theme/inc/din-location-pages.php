<?php
/**
 * Local "Solicitors in [City]" pages: config for page-location.php, keyed by page slug.
 *
 * Plan: 02_PROJECTS/2026-12-19_local-city-pages/PLAN.md (Numan, 19 Dec 2026).
 * Rules: every page carries genuinely local copy (districts, landlords, roads,
 * hospitals, industries) — never a city-swap template. Din's only office is in
 * Halifax: pages say we act for clients remotely, never "our [City] office".
 * Fee wording per 17 Dec rule: nothing to pay upfront; agreed fee on success.
 * Wales (Cardiff) uses Welsh housing law (Renting Homes (Wales) Act 2016).
 *
 * Keywords: "solicitors [city]" + service x city terms are ESTIMATES (Semrush had
 * no API units on 19 Dec) except housing disrepair sheffield 1,300/KD9,
 * housing disrepair birmingham 1,300/KD14 (Semrush 6 Nov). Verify when units return.
 *
 * Photos: Wikimedia Commons, credited per their licence in 'photo'.
 *
 * @package Din_Solicitors
 */

defined( 'ABSPATH' ) || exit;

/**
 * Regions shown on the Areas We Cover hub, in order. Each entry: slug => city label.
 * Only cities with a live page are listed (no dead links, no duplicates).
 *
 * @return array
 */
function dinsolicitors_location_regions() {
	return array(
		'Yorkshire'     => array(
			'solicitors-halifax'      => 'Halifax',
			'solicitors-bradford'     => 'Bradford',
			'solicitors-leeds'        => 'Leeds',
			'solicitors-huddersfield' => 'Huddersfield',
			'solicitors-sheffield'    => 'Sheffield',
		),
		'North West'    => array(
			'solicitors-manchester' => 'Manchester',
			'solicitors-liverpool'  => 'Liverpool',
		),
		'Midlands'      => array(
			'solicitors-birmingham' => 'Birmingham',
		),
		'North East'    => array(
			'solicitors-newcastle' => 'Newcastle',
		),
		'London'        => array(
			'solicitors-london' => 'London',
		),
		'Wales'         => array(
			'solicitors-cardiff' => 'Cardiff',
		),
	);
}

/**
 * Service links used on every city page (label, URL).
 *
 * @return array
 */
function dinsolicitors_location_service_urls() {
	return array(
		'hdr'      => array( 'Housing Disrepair', '/services/tenant-housing/housing-disrepair-claim/' ),
		'pi'       => array( 'Personal Injury', '/services/personal-injury/' ),
		'rta'      => array( 'Road Traffic Accidents', '/services/personal-injury/road-traffic-accident/' ),
		'work'     => array( 'Accidents at Work', '/services/personal-injury/accident-at-work/' ),
		'military' => array( 'Military Claims', '/services/military-personnel/' ),
		'debt'     => array( 'Debt Recovery', '/services/debt-recovery/' ),
	);
}

/**
 * Config for one city page, or null.
 *
 * @param string $slug Page slug.
 * @return array|null
 */
function dinsolicitors_location_config( $slug ) {
	$c = dinsolicitors_location_all();
	return isset( $c[ $slug ] ) ? $c[ $slug ] : null;
}

/**
 * All city configs.
 *
 * @return array
 */
function dinsolicitors_location_all() {
	return array(

		/* ------------------------------------------------------------------ BRADFORD */
		'solicitors-bradford' => array(
			'city'     => 'Bradford',
			'eyebrow'  => 'Bradford · West Yorkshire',
			'subtitle' => 'No Win No Fee solicitors for Bradford, Keighley, Shipley &amp; the wider district',
			'desc'     => 'Looking for <strong>solicitors in Bradford</strong>? Din Solicitors is a Halifax law firm just down the road, helping people across the Bradford district with housing disrepair, personal injury, road traffic and work accident claims, on a No Win No Fee basis where it applies.',
			'served'   => array( 'Bradford', 'Keighley', 'Shipley', 'Bingley', 'Ilkley', 'City of Bradford', 'West Yorkshire' ),
			'services' => array(
				'hdr'      => 'Damp, mould, leaks or broken heating in a council or housing association home, including Incommunities properties? We pursue repairs and compensation.',
				'pi'       => 'Injured in an accident that was not your fault, anywhere from the city centre to the Aire Valley.',
				'rta'      => 'Collisions on the M606, Canal Road, Leeds Road, Manningham Lane and the busy A650 and A647.',
				'work'     => 'Injuries in Bradford’s manufacturing, food production, warehousing and distribution workplaces.',
				'military' => 'Claims for serving and ex-forces personnel living in Bradford and Airedale.',
				'debt'     => 'Recovering unpaid invoices for Bradford businesses and sole traders.',
			),
			'local'    => array(
				array( 'Housing disrepair in Bradford', 'Many Bradford tenants rent from Incommunities, the district’s largest social landlord, or from other housing associations and the council. Older terraced and back-to-back housing in areas such as Manningham, Girlington, Little Horton and Bowling can be prone to damp, condensation and roof leaks. If you have reported a problem and your landlord has not fixed it within a reasonable time, you may be able to claim for the repairs and for the inconvenience and damage to your belongings.' ),
				array( 'Road traffic accidents around Bradford', 'The M606 links Bradford to the M62, and roads such as Canal Road, Leeds Road, Thornton Road and the A650 towards Shipley and Bingley carry heavy traffic every day. Whether you were a driver, passenger, cyclist or pedestrian, we can help you claim if another road user was to blame. Read more in our guide to <a href="/what-to-do-after-a-car-accident-that-wasnt-your-fault/">what to do after a car accident</a>.' ),
				array( 'Accidents at work', 'Bradford still has a strong manufacturing base, alongside food processing, engineering and large warehouses near the motorway. Your employer must provide safe equipment, training and a safe workplace. If you were hurt by machinery, a fall, a manual handling task or unsafe conditions, we can look at whether you have a claim.' ),
			),
			'areas_p'  => 'We act for clients right across the City of Bradford district, from the city centre to the towns and villages of the Aire and Wharfe valleys.',
			'areas'    => array( 'Bradford city centre', 'Manningham', 'Girlington', 'Heaton', 'Allerton', 'Thornton', 'Great Horton', 'Little Horton', 'Bowling', 'Wibsey', 'Idle', 'Eccleshill', 'Shipley', 'Saltaire', 'Bingley', 'Keighley', 'Ilkley', 'Queensbury' ),
			'hospital' => 'Bradford Royal Infirmary or Airedale General Hospital',
			'faqs'     => array(
				array( 'Do you have an office in Bradford?', 'Our office is in Halifax, about 8 miles from Bradford city centre. Most claims are handled entirely by phone, email and post, so you do not need to travel. If you would like to meet in person, you are welcome to visit us in Halifax.' ),
				array( 'Can you help Incommunities or council tenants in Bradford?', 'Yes. If you rent from Incommunities, another housing association or the council and your landlord has not carried out repairs you have reported, we can advise on a housing disrepair claim. Private tenants should contact us too, and we will explain the options.' ),
				array( 'Is there anything to pay with No Win No Fee?', 'There is nothing to pay upfront, and if your claim is not successful you do not pay our fees. If your claim succeeds, our agreed fee applies, and we explain it clearly in writing before you start.' ),
				array( 'How long do I have to make a claim?', 'For most personal injury claims the time limit is three years from the date of the accident. Housing disrepair claims are usually brought within six years of the disrepair. It is best to get advice as early as possible.' ),
			),
			'nearby'   => array( 'solicitors-halifax', 'solicitors-leeds', 'solicitors-huddersfield' ),
		),

		/* ------------------------------------------------------------------ LEEDS */
		'solicitors-leeds' => array(
			'city'     => 'Leeds',
			'eyebrow'  => 'Leeds · West Yorkshire',
			'subtitle' => 'No Win No Fee solicitors for Leeds, Morley, Pudsey &amp; Horsforth',
			'desc'     => 'Looking for <strong>solicitors in Leeds</strong>? Din Solicitors, a West Yorkshire firm based in Halifax, helps people across Leeds with housing disrepair, personal injury, road traffic accident and accident at work claims, on a No Win No Fee basis where it applies.',
			'served'   => array( 'Leeds', 'Morley', 'Pudsey', 'Horsforth', 'Otley', 'Wetherby', 'West Yorkshire' ),
			'services' => array(
				'hdr'      => 'Leeds City Council and housing association tenants living with damp, mould, leaks or faulty heating that has not been fixed.',
				'pi'       => 'Compensation for injuries caused by someone else’s negligence, from trips in the city centre to accidents in public places.',
				'rta'      => 'Crashes on the M621, M1, the Inner Ring Road, Armley Gyratory, A64 York Road and A61.',
				'work'     => 'Injuries on Leeds construction sites, in warehouses, retail, hospitality and offices.',
				'military' => 'Specialist claims for serving and former forces personnel in Leeds.',
				'debt'     => 'Chasing unpaid invoices for Leeds businesses, from letters before action to court.',
			),
			'local'    => array(
				array( 'Housing disrepair in Leeds', 'Leeds City Council manages one of the largest stocks of council homes in the country, and many more Leeds families rent from housing associations. Problems we often hear about include black mould, condensation, leaking roofs and windows, and broken boilers, particularly in older and high-rise blocks. Social landlords must investigate and repair reported hazards, and if they fail to act you may be able to claim for repairs and compensation.' ),
				array( 'Road traffic accidents in Leeds', 'Leeds has a busy road network: the M621 and M1 meet the city, the Inner Ring Road runs beneath the centre, and Armley Gyratory, Kirkstall Road and York Road are known pinch points. Cyclists and pedestrians face heavy traffic around the city centre and the universities. If you were injured by a careless driver, we can help you claim.' ),
				array( 'Accidents at work in Leeds', 'Leeds is a major centre for construction, retail, finance, healthcare and logistics. Building sites across the city, and the distribution parks around the M1 and M62, carry real risks. If your employer did not keep you safe, you may be able to claim for your injury and lost earnings.' ),
			),
			'areas_p'  => 'We help clients across the whole Leeds district, from inner-city neighbourhoods to the outer towns.',
			'areas'    => array( 'Leeds city centre', 'Headingley', 'Hyde Park', 'Harehills', 'Chapeltown', 'Beeston', 'Holbeck', 'Armley', 'Bramley', 'Kirkstall', 'Seacroft', 'Gipton', 'Roundhay', 'Middleton', 'Morley', 'Pudsey', 'Horsforth', 'Garforth', 'Otley', 'Wetherby' ),
			'hospital' => 'Leeds General Infirmary or St James’s University Hospital',
			'faqs'     => array(
				array( 'Do you have an office in Leeds?', 'Our office is in Halifax, West Yorkshire, around half an hour from Leeds. We handle most claims by phone, email and post, so you can start and run your claim without leaving home.' ),
				array( 'Can you help Leeds City Council tenants with disrepair?', 'Yes. If you have reported damp, mould, leaks or other disrepair to the council or your housing association and it has not been put right, we can advise on a housing disrepair claim for repairs and compensation.' ),
				array( 'Is there anything to pay with No Win No Fee?', 'There is nothing to pay upfront, and if your claim is not successful you do not pay our fees. If your claim succeeds, our agreed fee applies, and we explain it clearly in writing before you start.' ),
				array( 'I was hurt in a cycling accident in Leeds. Can I claim?', 'If a driver or another road user was to blame, very likely yes. Cycling injuries are often more serious than car injuries and are not limited by the whiplash tariff. See our <a href="/cycling-accident-claims-compensation/">cycling accident claims</a> guide.' ),
			),
			'nearby'   => array( 'solicitors-bradford', 'solicitors-halifax', 'solicitors-huddersfield' ),
		),

		/* ------------------------------------------------------------------ HUDDERSFIELD */
		'solicitors-huddersfield' => array(
			'city'     => 'Huddersfield',
			'eyebrow'  => 'Huddersfield · Kirklees',
			'subtitle' => 'No Win No Fee solicitors for Huddersfield, Dewsbury, Batley &amp; Kirklees',
			'desc'     => 'Looking for <strong>solicitors in Huddersfield</strong>? Din Solicitors is based in neighbouring Halifax and helps people across Huddersfield and Kirklees with housing disrepair, personal injury, road traffic and work accident claims, on a No Win No Fee basis where it applies.',
			'served'   => array( 'Huddersfield', 'Dewsbury', 'Batley', 'Holmfirth', 'Mirfield', 'Kirklees', 'West Yorkshire' ),
			'services' => array(
				'hdr'      => 'Kirklees Council and housing association tenants with damp, mould, leaks or heating problems that have been reported but not fixed.',
				'pi'       => 'Claims for injuries caused by other people’s carelessness, in Huddersfield town centre and across Kirklees.',
				'rta'      => 'Accidents on the M62, the A62 Leeds and Manchester Roads, the A629 towards Halifax and the town ring road.',
				'work'     => 'Injuries in Kirklees engineering, textile, chemical and manufacturing workplaces.',
				'military' => 'Support for serving and ex-forces personnel living in Kirklees.',
				'debt'     => 'Recovering unpaid debts for Huddersfield and Kirklees businesses.',
			),
			'local'    => array(
				array( 'Housing disrepair in Huddersfield and Kirklees', 'Kirklees Council is a major landlord across Huddersfield, Dewsbury and Batley, alongside several housing associations. Stone-built terraces and older estates in the Colne and Holme valleys can suffer from penetrating damp and condensation. If your landlord knows about a problem and has not fixed it, we can help you push for repairs and claim compensation.' ),
				array( 'Road traffic accidents around Huddersfield', 'The M62 crosses Kirklees between junctions 23 and 25, and the A62, A629 and A640 bring heavy traffic into the town. Steep hills and winter weather on routes over the Pennines add to the risks. If you were hurt as a driver, passenger, cyclist or pedestrian and someone else was at fault, you may be able to claim.' ),
				array( 'Accidents at work in Kirklees', 'Huddersfield has a long engineering and manufacturing history, and Kirklees is still home to textile mills, chemical works and factories. Machinery, manual handling and falls are common causes of workplace injuries. Our <a href="/services/personal-injury/accident-at-work/machinery-accident-injury-claim/">machinery accident claims</a> page explains your rights.' ),
			),
			'areas_p'  => 'From Huddersfield town centre we cover the whole of Kirklees, including the valleys and the North Kirklees towns.',
			'areas'    => array( 'Huddersfield town centre', 'Lockwood', 'Paddock', 'Birkby', 'Fartown', 'Marsh', 'Lindley', 'Dalton', 'Almondbury', 'Moldgreen', 'Holmfirth', 'Honley', 'Slaithwaite', 'Marsden', 'Mirfield', 'Dewsbury', 'Batley', 'Heckmondwike', 'Cleckheaton' ),
			'hospital' => 'Huddersfield Royal Infirmary or Dewsbury and District Hospital',
			'faqs'     => array(
				array( 'Do you have an office in Huddersfield?', 'Our office is in Halifax, around 7 miles away. Most claims are handled by phone, email and post, and you are welcome to visit us in Halifax if you would rather meet in person.' ),
				array( 'Can you help Kirklees Council tenants?', 'Yes. If you rent from Kirklees Council or a housing association and reported repairs have not been done, we can advise on a housing disrepair claim.' ),
				array( 'Is there anything to pay with No Win No Fee?', 'There is nothing to pay upfront, and if your claim is not successful you do not pay our fees. If your claim succeeds, our agreed fee applies, and we explain it clearly in writing before you start.' ),
				array( 'How long do I have to make a claim?', 'Most personal injury claims must be started within three years of the accident. Housing disrepair claims are usually brought within six years. The sooner you get advice, the easier it is to gather evidence.' ),
			),
			'nearby'   => array( 'solicitors-halifax', 'solicitors-bradford', 'solicitors-leeds' ),
		),

		/* ------------------------------------------------------------------ SHEFFIELD */
		'solicitors-sheffield' => array(
			'city'     => 'Sheffield',
			'eyebrow'  => 'Sheffield · South Yorkshire',
			'subtitle' => 'Housing disrepair &amp; No Win No Fee claims for Sheffield and South Yorkshire',
			'desc'     => 'Looking for <strong>solicitors in Sheffield</strong>? Din Solicitors, a Yorkshire law firm, helps Sheffield tenants and accident victims with housing disrepair, personal injury, road traffic and work accident claims, on a No Win No Fee basis where it applies.',
			'served'   => array( 'Sheffield', 'Rotherham', 'Barnsley', 'Chesterfield', 'South Yorkshire' ),
			'services' => array(
				'hdr'      => 'Sheffield City Council and housing association tenants with damp, mould, leaks, broken heating or unsafe homes.',
				'pi'       => 'Compensation for injuries caused by someone else, from city-centre trips to accidents in shops and parks.',
				'rta'      => 'Collisions on the M1, the Sheffield Parkway, the A61 and the inner ring road.',
				'work'     => 'Injuries in Sheffield’s steel, engineering, advanced manufacturing and logistics workplaces.',
				'military' => 'Specialist claims for serving and ex-forces personnel in South Yorkshire.',
				'debt'     => 'Debt recovery for Sheffield businesses and sole traders.',
			),
			'local'    => array(
				array( 'Housing disrepair in Sheffield', 'Sheffield City Council is one of the biggest landlords in Yorkshire, and thousands more Sheffield households rent from housing associations. We hear from tenants in estates such as Parson Cross, the Manor, Gleadless Valley and Burngreave about persistent damp, mould, draughty windows and heating that keeps breaking down. If you have reported disrepair and it has not been fixed, you may be able to claim for repairs and compensation.' ),
				array( 'Road traffic accidents in Sheffield', 'The M1 runs along the city’s eastern edge, and the Sheffield Parkway, A61 and inner ring road carry heavy traffic. Steep hills, trams and winter weather add to the risks for drivers, cyclists and pedestrians. If another road user caused your accident, we can help you claim.' ),
				array( 'Accidents at work in Sheffield', 'Sheffield is still famous for steel and engineering, and today’s advanced manufacturing and distribution sites carry real risks from heavy machinery, hot materials and lifting. Employers must provide training, guarding and protective equipment. If they fell short and you were hurt, you may have a claim.' ),
			),
			'areas_p'  => 'We act for clients in every part of Sheffield and across South Yorkshire.',
			'areas'    => array( 'Sheffield city centre', 'Page Hall', 'Burngreave', 'Firth Park', 'Darnall', 'Attercliffe', 'Parson Cross', 'Southey Green', 'Gleadless', 'Manor', 'Arbourthorne', 'Hillsborough', 'Walkley', 'Crookes', 'Sharrow', 'Heeley', 'Rotherham', 'Barnsley' ),
			'hospital' => 'the Northern General Hospital or the Royal Hallamshire Hospital',
			'faqs'     => array(
				array( 'Do you have an office in Sheffield?', 'Our office is in Halifax, West Yorkshire. We act for Sheffield clients by phone, email and post, so you can make a claim without travelling.' ),
				array( 'Can Sheffield City Council tenants claim for disrepair?', 'Yes. If you have told the council or your housing association about damp, mould, leaks or other disrepair and they have not fixed it within a reasonable time, you may be able to claim for repairs and compensation.' ),
				array( 'Is there anything to pay with No Win No Fee?', 'There is nothing to pay upfront, and if your claim is not successful you do not pay our fees. If your claim succeeds, our agreed fee applies, and we explain it clearly in writing before you start.' ),
				array( 'How much compensation could I get for housing disrepair?', 'It depends on how serious the disrepair is, how long it lasted and how it affected you and your belongings. Our <a href="/housing-disrepair-compensation-calculator/">housing disrepair compensation calculator</a> gives a quick estimate.' ),
			),
			'nearby'   => array( 'solicitors-huddersfield', 'solicitors-leeds', 'solicitors-manchester' ),
		),

		/* ------------------------------------------------------------------ MANCHESTER */
		'solicitors-manchester' => array(
			'city'     => 'Manchester',
			'eyebrow'  => 'Manchester · Greater Manchester',
			'subtitle' => 'No Win No Fee solicitors for Manchester, Salford, Oldham, Rochdale &amp; Stockport',
			'desc'     => 'Looking for <strong>solicitors in Manchester</strong>? Din Solicitors, based just over the Pennines in Halifax, helps people across Greater Manchester with housing disrepair, personal injury, road traffic and accident at work claims, on a No Win No Fee basis where it applies.',
			'served'   => array( 'Manchester', 'Salford', 'Oldham', 'Rochdale', 'Stockport', 'Bolton', 'Trafford', 'Greater Manchester' ),
			'services' => array(
				'hdr'      => 'Council and housing association tenants across Greater Manchester living with damp, mould, leaks or broken heating.',
				'pi'       => 'Claims for injuries caused by someone else’s negligence, in the city centre and across the boroughs.',
				'rta'      => 'Accidents on the M60, M62, Mancunian Way, A6, A34 and Princess Parkway, and cyclist and tram incidents.',
				'work'     => 'Injuries in Trafford Park, airport, construction, warehousing and hospitality workplaces.',
				'military' => 'Specialist claims for serving and ex-forces personnel in Greater Manchester.',
				'debt'     => 'Recovering unpaid invoices for Manchester businesses.',
			),
			'local'    => array(
				array( 'Housing disrepair in Manchester', 'Social homes across Greater Manchester are run by a mix of councils and housing associations. Damp and mould is a serious issue in the region’s older terraces and tower blocks, and the death of two-year-old Awaab Ishak in Rochdale led to Awaab’s Law, which now sets deadlines for social landlords in England to deal with dangerous damp and mould. If your landlord has not acted, we can help.' ),
				array( 'Road traffic accidents in Greater Manchester', 'The M60 ring road, the M62, M61 and M56 all feed into the city, and roads such as the Mancunian Way, the A6 and Princess Parkway are among the busiest in the North West. Cyclists, pedestrians and tram passengers are also at risk. If someone else caused your accident, you may be able to claim.' ),
				array( 'Accidents at work in Manchester', 'Trafford Park is one of Europe’s largest industrial estates, Manchester Airport employs thousands, and the city centre has seen years of construction. Warehouse, factory, building site and hospitality workers all face hazards. If your employer failed to keep you safe, we can advise on a claim.' ),
			),
			'areas_p'  => 'We act for clients across the city of Manchester and the surrounding Greater Manchester boroughs.',
			'areas'    => array( 'Manchester city centre', 'Moss Side', 'Hulme', 'Rusholme', 'Longsight', 'Levenshulme', 'Gorton', 'Ancoats', 'Cheetham Hill', 'Harpurhey', 'Wythenshawe', 'Didsbury', 'Salford', 'Eccles', 'Oldham', 'Rochdale', 'Bolton', 'Bury', 'Stockport', 'Trafford', 'Wigan', 'Ashton-under-Lyne' ),
			'hospital' => 'Manchester Royal Infirmary, Wythenshawe Hospital or Salford Royal',
			'faqs'     => array(
				array( 'Do you have an office in Manchester?', 'Our office is in Halifax, West Yorkshire. We act for Manchester clients by phone, email and post, so you can make and run your claim without travelling.' ),
				array( 'What is Awaab’s Law?', 'Awaab’s Law requires social landlords in England to investigate and fix dangerous damp and mould, and other serious hazards, within set time limits. It is named after Awaab Ishak, who died in Rochdale in 2020 after exposure to mould in his family’s housing association flat. Read our <a href="/damp-and-mould-what-awaabs-law-means-for-tenants/">Awaab’s Law guide</a>.' ),
				array( 'Is there anything to pay with No Win No Fee?', 'There is nothing to pay upfront, and if your claim is not successful you do not pay our fees. If your claim succeeds, our agreed fee applies, and we explain it clearly in writing before you start.' ),
				array( 'Can I claim after an accident on a Manchester tram?', 'If the accident was caused by someone else’s negligence, such as a driver, the operator or a hazard that should have been dealt with, you may be able to claim. Our <a href="/train-and-rail-accident-claims/">train and rail accident claims</a> guide explains more.' ),
			),
			'nearby'   => array( 'solicitors-liverpool', 'solicitors-halifax', 'solicitors-huddersfield' ),
		),

		/* ------------------------------------------------------------------ LIVERPOOL */
		'solicitors-liverpool' => array(
			'city'     => 'Liverpool',
			'eyebrow'  => 'Liverpool · Merseyside',
			'subtitle' => 'No Win No Fee solicitors for Liverpool, Bootle, Kirkby &amp; Merseyside',
			'desc'     => 'Looking for <strong>solicitors in Liverpool</strong>? Din Solicitors helps people across Liverpool and Merseyside with housing disrepair, personal injury, road traffic and work accident claims, on a No Win No Fee basis where it applies.',
			'served'   => array( 'Liverpool', 'Bootle', 'Kirkby', 'Birkenhead', 'Knowsley', 'Sefton', 'Merseyside' ),
			'services' => array(
				'hdr'      => 'Housing association and council tenants in Liverpool with damp, mould, leaks or heating that has not been repaired.',
				'pi'       => 'Compensation for injuries caused by someone else, from the city centre to the waterfront.',
				'rta'      => 'Crashes on the M62, M57, M58, Queens Drive, the A5036 and through the Mersey tunnels.',
				'work'     => 'Injuries at the port, in warehouses, construction and hospitality across Merseyside.',
				'military' => 'Specialist claims for serving and ex-forces personnel in Merseyside.',
				'debt'     => 'Recovering money owed to Liverpool businesses.',
			),
			'local'    => array(
				array( 'Housing disrepair in Liverpool', 'Most of Liverpool’s social housing is run by housing associations rather than the council, and a large share of the city’s homes are older Victorian and Edwardian terraces, which can suffer from damp, leaking roofs and poor insulation. If you have reported disrepair to your landlord and nothing has been done, we can help you claim for repairs and compensation.' ),
				array( 'Road traffic accidents in Liverpool', 'The M62 ends at the edge of the city, the M57 and M58 serve the north, and Queens Drive circles the suburbs. The A5036 carries port traffic to Bootle and Seaforth, and the Mersey tunnels link Liverpool to the Wirral. If you were hurt in a crash that was not your fault, we can help.' ),
				array( 'Accidents at work in Liverpool', 'The Port of Liverpool and the warehouses and distribution sites around it employ thousands of people, alongside construction, hospitality and the visitor economy. Heavy goods, machinery and loading work carry real risks. If your employer let you down, you may be able to claim.' ),
			),
			'areas_p'  => 'We act for clients across Liverpool and the wider Merseyside area.',
			'areas'    => array( 'Liverpool city centre', 'Anfield', 'Everton', 'Kensington', 'Toxteth', 'Dingle', 'Walton', 'Fazakerley', 'Norris Green', 'Croxteth', 'Wavertree', 'Old Swan', 'Speke', 'Garston', 'Bootle', 'Kirkby', 'Huyton', 'Birkenhead' ),
			'hospital' => 'the Royal Liverpool University Hospital or Aintree Hospital',
			'faqs'     => array(
				array( 'Do you have an office in Liverpool?', 'Our office is in Halifax, West Yorkshire. We act for Liverpool clients by phone, email and post, so you can make a claim without travelling.' ),
				array( 'My housing association will not fix the damp. What can I do?', 'Keep a record of when you reported the problem and take photos. If your landlord has had a reasonable time to repair and has not, you may be able to bring a housing disrepair claim for the repairs and compensation. We can advise.' ),
				array( 'Is there anything to pay with No Win No Fee?', 'There is nothing to pay upfront, and if your claim is not successful you do not pay our fees. If your claim succeeds, our agreed fee applies, and we explain it clearly in writing before you start.' ),
				array( 'How long do I have to make a claim?', 'Most personal injury claims must be started within three years of the accident. Housing disrepair claims are usually brought within six years. It is best to get advice early.' ),
			),
			'nearby'   => array( 'solicitors-manchester', 'solicitors-halifax', 'solicitors-birmingham' ),
		),

		/* ------------------------------------------------------------------ BIRMINGHAM */
		'solicitors-birmingham' => array(
			'city'     => 'Birmingham',
			'eyebrow'  => 'Birmingham · West Midlands',
			'subtitle' => 'Housing disrepair &amp; No Win No Fee claims for Birmingham and the West Midlands',
			'desc'     => 'Looking for <strong>solicitors in Birmingham</strong>? Din Solicitors helps Birmingham tenants and accident victims with housing disrepair, personal injury, road traffic and work accident claims, on a No Win No Fee basis where it applies.',
			'served'   => array( 'Birmingham', 'Sutton Coldfield', 'Solihull', 'West Bromwich', 'Smethwick', 'West Midlands' ),
			'services' => array(
				'hdr'      => 'Birmingham City Council and housing association tenants with damp, mould, leaks, broken heating or unsafe homes.',
				'pi'       => 'Claims for injuries caused by other people’s negligence, across Birmingham and the Black Country.',
				'rta'      => 'Collisions on the M6, M5, M42, the A38 Aston Expressway, the A45 and around Spaghetti Junction.',
				'work'     => 'Injuries in West Midlands manufacturing, automotive, warehousing and construction workplaces.',
				'military' => 'Specialist claims for serving and ex-forces personnel in the West Midlands.',
				'debt'     => 'Debt recovery for Birmingham businesses.',
			),
			'local'    => array(
				array( 'Housing disrepair in Birmingham', 'Birmingham City Council is one of the largest council landlords in the country, and many more families rent from housing associations. Tenants in areas such as Aston, Handsworth, Small Heath and Kingstanding regularly report damp, black mould, leaks and heating failures. If your landlord has been told about disrepair and has not fixed it, you may be able to claim for repairs and compensation. Our <a href="/services/tenant-housing/housing-disrepair-claim/council-housing-disrepair/">council housing disrepair</a> page explains how it works.' ),
				array( 'Road traffic accidents in Birmingham', 'Birmingham sits at the heart of the motorway network, where the M6, M5 and M42 meet, with Spaghetti Junction at Gravelly Hill and the A38 running through the city centre tunnels. Busy routes such as the A45 Coventry Road and A34 add to the risks. If you were injured by another road user, we can help you claim.' ),
				array( 'Accidents at work in Birmingham', 'Manufacturing, automotive supply chains, logistics and construction all employ large numbers of people in and around Birmingham. Machinery, forklifts, falls and lifting injuries are common. If your employer did not provide a safe workplace, you may have a claim.' ),
			),
			'areas_p'  => 'We act for clients across Birmingham and the surrounding West Midlands towns.',
			'areas'    => array( 'Birmingham city centre', 'Aston', 'Handsworth', 'Lozells', 'Small Heath', 'Sparkbrook', 'Sparkhill', 'Bordesley Green', 'Alum Rock', 'Erdington', 'Kingstanding', 'Perry Barr', 'Edgbaston', 'Selly Oak', 'Moseley', 'Kings Heath', 'Northfield', 'Sutton Coldfield', 'Solihull', 'West Bromwich' ),
			'hospital' => 'the Queen Elizabeth Hospital or Heartlands Hospital',
			'faqs'     => array(
				array( 'Do you have an office in Birmingham?', 'Our office is in Halifax, West Yorkshire. We act for Birmingham clients by phone, email and post, so you can claim without travelling.' ),
				array( 'Can Birmingham City Council tenants claim for disrepair?', 'Yes. If you have reported damp, mould, leaks or other problems to the council and they have not been repaired within a reasonable time, you may be able to claim for the repairs and for compensation.' ),
				array( 'Is there anything to pay with No Win No Fee?', 'There is nothing to pay upfront, and if your claim is not successful you do not pay our fees. If your claim succeeds, our agreed fee applies, and we explain it clearly in writing before you start.' ),
				array( 'How much is a housing disrepair claim worth?', 'It depends on the type of disrepair, how long it lasted and how it affected your family and belongings. Try our <a href="/housing-disrepair-compensation-calculator/">housing disrepair compensation calculator</a> for an estimate.' ),
			),
			'nearby'   => array( 'solicitors-london', 'solicitors-manchester', 'solicitors-sheffield' ),
		),

		/* ------------------------------------------------------------------ LONDON */
		'solicitors-london' => array(
			'city'     => 'London',
			'eyebrow'  => 'London',
			'subtitle' => 'Housing disrepair &amp; No Win No Fee claims across the London boroughs',
			'desc'     => 'Looking for <strong>solicitors in London</strong>? Din Solicitors helps Londoners with housing disrepair, personal injury, road traffic and work accident claims, on a No Win No Fee basis where it applies, handled remotely from our office in West Yorkshire.',
			'served'   => array( 'London', 'Greater London' ),
			'services' => array(
				'hdr'      => 'Council and housing association tenants in every London borough with damp, mould, leaks or broken heating.',
				'pi'       => 'Compensation for injuries caused by someone else’s negligence, on London’s streets, in shops and public places.',
				'rta'      => 'Pedestrian, cyclist, bus, car, motorbike and delivery rider accidents across the capital.',
				'work'     => 'Injuries on construction sites, in warehouses, hospitality, retail and delivery work.',
				'military' => 'Specialist claims for serving and ex-forces personnel in London.',
				'debt'     => 'Debt recovery for London businesses and sole traders.',
			),
			'local'    => array(
				array( 'Housing disrepair in London', 'London has more social housing than anywhere else in England, run by the borough councils and by large housing associations. Damp and mould in overcrowded flats and older blocks is one of the most common problems we hear about. Social landlords in England must now deal with dangerous damp and mould within set deadlines under Awaab’s Law. If your landlord has not acted, you may be able to claim for repairs and compensation.' ),
				array( 'Road traffic accidents in London', 'London’s roads are shared by buses, taxis, lorries, delivery riders, cyclists, e-scooters and huge numbers of pedestrians. Pedestrians and cyclists are especially vulnerable. If you were injured by a careless driver, we can help. See our guides to <a href="/pedestrian-accident-claims-compensation/">pedestrian accident claims</a> and <a href="/bus-and-coach-accident-claims/">bus accident claims</a>.' ),
				array( 'Accidents at work in London', 'Construction sites, warehouses, kitchens, hotels and delivery work all carry risks. Employers must provide training, safe equipment and a safe place of work. If they did not, and you were hurt, you may be able to claim for your injury and lost earnings.' ),
			),
			'areas_p'  => 'We act for clients in all 32 London boroughs, including:',
			'areas'    => array( 'Tower Hamlets', 'Newham', 'Hackney', 'Islington', 'Camden', 'Southwark', 'Lambeth', 'Lewisham', 'Greenwich', 'Haringey', 'Enfield', 'Brent', 'Ealing', 'Hounslow', 'Barking and Dagenham', 'Waltham Forest', 'Croydon', 'Wandsworth' ),
			'hospital' => 'a London hospital',
			'faqs'     => array(
				array( 'Do you have an office in London?', 'No. Our office is in Halifax, West Yorkshire, and we act for London clients by phone, email and post. Housing disrepair and personal injury claims can be run entirely remotely.' ),
				array( 'Can I claim against my London council for disrepair?', 'If you rent from a London borough council or a housing association, have reported disrepair, and it has not been fixed within a reasonable time, you may be able to claim for repairs and compensation. Leaseholders and private tenants should contact us too, and we will explain the options.' ),
				array( 'Is there anything to pay with No Win No Fee?', 'There is nothing to pay upfront, and if your claim is not successful you do not pay our fees. If your claim succeeds, our agreed fee applies, and we explain it clearly in writing before you start.' ),
				array( 'I was hit by a vehicle while cycling in London. Can I claim?', 'If the driver was to blame, very likely yes. Cyclists are not covered by the whiplash tariff, so injuries are valued in full. Our <a href="/cycling-accident-claims-compensation/">cycling accident claims</a> guide explains more.' ),
			),
			'nearby'   => array( 'solicitors-birmingham', 'solicitors-cardiff', 'solicitors-manchester' ),
		),

		/* ------------------------------------------------------------------ NEWCASTLE */
		'solicitors-newcastle' => array(
			'city'     => 'Newcastle',
			'eyebrow'  => 'Newcastle upon Tyne · Tyne and Wear',
			'subtitle' => 'No Win No Fee solicitors for Newcastle, Gateshead, Sunderland &amp; Tyneside',
			'desc'     => 'Looking for <strong>solicitors in Newcastle</strong>? Din Solicitors helps people across Newcastle and Tyneside with housing disrepair, personal injury, road traffic and work accident claims, on a No Win No Fee basis where it applies.',
			'served'   => array( 'Newcastle upon Tyne', 'Gateshead', 'Sunderland', 'North Tyneside', 'South Tyneside', 'Tyne and Wear' ),
			'services' => array(
				'hdr'      => 'Council and housing association tenants across Tyneside with damp, mould, leaks or heating problems.',
				'pi'       => 'Claims for injuries caused by someone else’s negligence, in the city and across Tyne and Wear.',
				'rta'      => 'Accidents on the A1 Western Bypass, A19, A167, the Central Motorway and through the Tyne Tunnel.',
				'work'     => 'Injuries in port, offshore, manufacturing, construction and warehouse workplaces.',
				'military' => 'Specialist claims for serving and ex-forces personnel in the North East.',
				'debt'     => 'Recovering unpaid invoices for North East businesses.',
			),
			'local'    => array(
				array( 'Housing disrepair in Newcastle', 'Newcastle City Council and several housing associations own a large share of homes in the city, and Tyneside flats and older terraces can suffer from damp, condensation and leaks, especially through cold North East winters. If you have reported disrepair and your landlord has not fixed it, we can help you claim for repairs and compensation.' ),
				array( 'Road traffic accidents around Newcastle', 'The A1 Western Bypass, the A19 and the Tyne Tunnel, the A167 and the Central Motorway carry most of the region’s traffic, and city-centre streets are busy with buses, cyclists and pedestrians. If you were hurt in an accident that was not your fault, you may be able to claim.' ),
				array( 'Accidents at work in the North East', 'The Tyne still supports port, offshore and engineering work, alongside manufacturing, construction and large warehouses. Heavy lifting, machinery and work at height cause many injuries. If your employer failed to keep you safe, we can advise on a claim.' ),
			),
			'areas_p'  => 'We act for clients across Newcastle and the surrounding Tyne and Wear area.',
			'areas'    => array( 'Newcastle city centre', 'Byker', 'Walker', 'Heaton', 'Jesmond', 'Gosforth', 'Fenham', 'Benwell', 'Elswick', 'Westerhope', 'Kenton', 'Newburn', 'Gateshead', 'Wallsend', 'North Shields', 'South Shields', 'Sunderland' ),
			'hospital' => 'the Royal Victoria Infirmary or the Freeman Hospital',
			'faqs'     => array(
				array( 'Do you have an office in Newcastle?', 'Our office is in Halifax, West Yorkshire. We act for Newcastle clients by phone, email and post, so you can make a claim without travelling.' ),
				array( 'Can council tenants in Newcastle claim for disrepair?', 'Yes. If you have reported damp, mould, leaks or other disrepair to the council or your housing association and it has not been fixed within a reasonable time, you may be able to claim.' ),
				array( 'Is there anything to pay with No Win No Fee?', 'There is nothing to pay upfront, and if your claim is not successful you do not pay our fees. If your claim succeeds, our agreed fee applies, and we explain it clearly in writing before you start.' ),
				array( 'How long do I have to make a claim?', 'Most personal injury claims must be started within three years of the accident. Housing disrepair claims are usually brought within six years. It is best to get advice early.' ),
			),
			'nearby'   => array( 'solicitors-leeds', 'solicitors-bradford', 'solicitors-manchester' ),
		),

		/* ------------------------------------------------------------------ CARDIFF (WALES) */
		'solicitors-cardiff' => array(
			'city'     => 'Cardiff',
			'eyebrow'  => 'Cardiff · Wales',
			'subtitle' => 'No Win No Fee solicitors for Cardiff, Newport, Barry &amp; South Wales',
			'desc'     => 'Looking for <strong>solicitors in Cardiff</strong>? Din Solicitors helps people across Cardiff and South Wales with housing disrepair, personal injury, road traffic and work accident claims, on a No Win No Fee basis where it applies.',
			'served'   => array( 'Cardiff', 'Newport', 'Barry', 'Penarth', 'Caerphilly', 'Pontypridd', 'South Wales', 'Wales' ),
			'services' => array(
				'hdr'      => 'Council and housing association contract-holders in Cardiff with damp, mould, leaks or homes that are not fit to live in.',
				'pi'       => 'Compensation for injuries caused by someone else’s negligence, in Cardiff and across South Wales.',
				'rta'      => 'Accidents on the M4, A48, A470, Newport Road and Cardiff city-centre streets.',
				'work'     => 'Injuries in Cardiff docks, construction, manufacturing, retail and hospitality workplaces.',
				'military' => 'Specialist claims for serving and ex-forces personnel in Wales.',
				'debt'     => 'Debt recovery for Cardiff and South Wales businesses.',
			),
			'local'    => array(
				array( 'Housing disrepair in Cardiff: Welsh law is different', 'Since 1 December 2022, renting in Wales has been governed by the Renting Homes (Wales) Act 2016. Tenants are now called “contract-holders”, and landlords, including Cardiff Council and housing associations, must keep the home in repair and fit for human habitation. If your landlord has not dealt with damp, mould, leaks or other hazards after you reported them, you may be able to claim for repairs and compensation. Awaab’s Law applies in England, not Wales, so we advise under the Welsh rules.' ),
				array( 'Road traffic accidents around Cardiff', 'The M4 runs along the north of the city, and the A48, A470 and Newport Road are among the busiest routes in Wales. Match days and events in the city centre bring heavy crowds and traffic. If you were injured by another road user, we can help you claim.' ),
				array( 'Accidents at work in South Wales', 'Cardiff’s docks, construction sites, factories, offices and its busy retail and hospitality sector all carry risks. If your employer did not provide proper training, equipment or a safe workplace and you were hurt, you may be able to claim for your injury and lost earnings.' ),
			),
			'areas_p'  => 'We act for clients across Cardiff and the wider South Wales area.',
			'areas'    => array( 'Cardiff city centre', 'Splott', 'Adamsdown', 'Grangetown', 'Butetown', 'Cardiff Bay', 'Riverside', 'Canton', 'Ely', 'Caerau', 'Fairwater', 'Llanrumney', 'Rumney', 'St Mellons', 'Roath', 'Cathays', 'Llanishen', 'Penarth', 'Barry', 'Newport' ),
			'hospital' => 'the University Hospital of Wales',
			'faqs'     => array(
				array( 'Do you act for clients in Wales?', 'Yes. We act for clients across England and Wales. Our office is in Halifax, West Yorkshire, and we handle Cardiff claims by phone, email and post.' ),
				array( 'Is housing disrepair law different in Wales?', 'Yes. Since December 2022 the Renting Homes (Wales) Act 2016 applies. Landlords must keep homes in repair and fit for human habitation, and tenants are called contract-holders. We advise on Welsh claims under these rules.' ),
				array( 'Is there anything to pay with No Win No Fee?', 'There is nothing to pay upfront, and if your claim is not successful you do not pay our fees. If your claim succeeds, our agreed fee applies, and we explain it clearly in writing before you start.' ),
				array( 'How long do I have to make a personal injury claim in Wales?', 'The same as in England: usually three years from the date of the accident, or from when you first knew your injury was linked to it.' ),
			),
			'nearby'   => array( 'solicitors-london', 'solicitors-birmingham', 'solicitors-liverpool' ),
		),
	);
}

/**
 * Banner photo credits (Wikimedia Commons; licence terms require attribution).
 *
 * @return array
 */
function dinsolicitors_location_photos() {
	return array(
		'solicitors-halifax' => array( 'title' => 'The Piece Hall, Halifax', 'alt' => 'The Piece Hall, Halifax', 'author' => 'Steven Haslington', 'licence' => 'CC BY-SA 2.0', 'licence_url' => 'https://creativecommons.org/licenses/by-sa/2.0', 'source' => 'https://commons.wikimedia.org/wiki/File:The_Piece_Hall_(geograph_5497809).jpg' ),
		'solicitors-bradford' => array( 'title' => 'Bradford City Hall', 'alt' => 'Bradford City Hall', 'author' => 'Benjamin Smith', 'licence' => 'CC BY-SA 4.0', 'licence_url' => 'https://creativecommons.org/licenses/by-sa/4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Bradford_-_City_Hall_-_06.jpg' ),
		'solicitors-cardiff' => array( 'title' => 'Cardiff Castle keep', 'alt' => 'Cardiff Castle keep', 'author' => 'The wub', 'licence' => 'CC BY-SA 4.0', 'licence_url' => 'https://creativecommons.org/licenses/by-sa/4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Cardiff_Castle_-_2022-08-18_(18).jpg' ),
		'solicitors-huddersfield' => array( 'title' => 'Huddersfield railway station, St George’s Square', 'alt' => 'Huddersfield railway station, St George’s Square', 'author' => 'Tim Green', 'licence' => 'CC BY 2.0', 'licence_url' => 'https://creativecommons.org/licenses/by/2.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Huddersfield_Station.jpg' ),
		'solicitors-leeds' => array( 'title' => 'Leeds Town Hall', 'alt' => 'Leeds Town Hall', 'author' => 'derek dye', 'licence' => 'CC BY-SA 2.0', 'licence_url' => 'https://creativecommons.org/licenses/by-sa/2.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Leeds_Town_Hall_(geograph_5671640).jpg' ),
		'solicitors-birmingham' => array( 'title' => 'The Library of Birmingham', 'alt' => 'The Library of Birmingham', 'author' => 'Alex Liivet from Chester, United Kingdom', 'licence' => 'CC0', 'licence_url' => 'https://creativecommons.org/publicdomain/zero/1.0/deed.en', 'source' => 'https://commons.wikimedia.org/wiki/File:Library_of_Birmingham_(32958941706).jpg' ),
		'solicitors-manchester' => array( 'title' => 'Manchester Town Hall', 'alt' => 'Manchester Town Hall', 'author' => 'Julius (User:Juliux)', 'licence' => 'CC BY-SA 3.0', 'licence_url' => 'https://creativecommons.org/licenses/by-sa/3.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Manchester_town_hall.jpg' ),
		'solicitors-liverpool' => array( 'title' => 'The Royal Liver Building, Liverpool', 'alt' => 'The Royal Liver Building, Liverpool', 'author' => 'CityFeedback', 'licence' => 'CC BY-SA 3.0', 'licence_url' => 'https://creativecommons.org/licenses/by-sa/3.0/', 'source' => 'https://commons.wikimedia.org/wiki/File:Royal_Liver_Building.jpg' ),
		'solicitors-sheffield' => array( 'title' => 'Sheffield Winter Garden', 'alt' => 'Sheffield Winter Garden', 'author' => 'Mr Ignavy', 'licence' => 'CC BY-SA 2.0', 'licence_url' => 'https://creativecommons.org/licenses/by-sa/2.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Winter_Garden_-_Sheffield_(geograph_7050537).jpg' ),
		'solicitors-london' => array( 'title' => 'Tower Bridge, London', 'alt' => 'Tower Bridge, London', 'author' => 'Fuzzypiggy', 'licence' => 'CC BY-SA 3.0', 'licence_url' => 'https://creativecommons.org/licenses/by-sa/3.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Tower_Bridge_at_Dawn.jpg' ),
		'solicitors-newcastle' => array( 'title' => 'The Tyne Bridge, Newcastle', 'alt' => 'The Tyne Bridge, Newcastle', 'author' => 'Bob Castle', 'licence' => 'CC BY-SA 3.0', 'licence_url' => 'https://creativecommons.org/licenses/by-sa/3.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Tyne_Bridge.jpg' ),
	);
}
