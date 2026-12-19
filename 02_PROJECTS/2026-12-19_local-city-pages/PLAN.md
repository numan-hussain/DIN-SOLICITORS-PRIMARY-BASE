# Local City Pages: Plan (England & Wales)

- **Requested by:** Numan, 19 Dec 2026. He sent a screenshot of another firm's "Locations We Serve Across the UK" chip list and asked for the same approach.
- **Status:** PHASE 1 LIVE (19 Dec 2026). Hub /areas-we-cover/ (#489) + 10 city pages: Bradford #490, Leeds #491, Huddersfield #492, Sheffield #493, Manchester #494, Liverpool #495, Birmingham #496, London #497, Newcastle #498, Cardiff #499. Template page-location.php + inc/din-location-pages.php; Wikimedia Commons landmark photos with credits. Keywords ESTIMATED (Semrush out of units) — verify later. Local facts (landlords, hospitals) need a human check. Phase 2 not started.
- **Owner:** Claude writes the copy and builds the pages. Codex makes the city images.

---

## 1. Goal
Rank for local searches such as "solicitors bradford", "housing disrepair manchester" and "personal injury solicitors leeds" across England & Wales.

How it works:
- One **Areas We Cover** hub page.
- One strong page per big city.
- Each city page lists all our services with a local angle.
- Each city page names the smaller towns and districts around it, so it also picks up searches like "solicitors keighley" and "housing disrepair moss side".

## 2. Rules (to avoid a Google penalty or an SRA problem)

1. **No copy-paste pages.** Google treats near-identical "city-swap" pages as *doorway pages* and can demote the whole site.
   - Every page needs at least 50% unique local content: districts, the local council and housing associations, main roads and accident hotspots, the local hospital, the local court, and the main local industries.
   - Target 1,000–1,300 words per page. That is the same depth as the live `/solicitors-halifax/` page (about 1,160 words), which is the model.
2. **Be honest about the office.** Our only office is in Halifax.
   - City pages say "we act for clients in Bradford by phone, video and post, from our Halifax office".
   - They never say "our Bradford office" or "visit us in Manchester".
   - Schema is `LegalService` with the real Halifax address and `areaServed` = the city. There is **no fake LocalBusiness address and no fake Google Business Profile**, because both break SRA rules and Google's terms.
3. **Fee wording rule (18 Dec):** "No Win No Fee, nothing to pay upfront; if your claim succeeds, our agreed fee applies, explained in writing before you start." Never say "no cost" or "free". "Free" is allowed only for the eligibility check.
4. **No guarantees and no "you're entitled to £X"** (CAP / SRA).
5. **Wales is different for housing disrepair.**
   - Since Dec 2022 the Renting Homes (Wales) Act 2016 applies: tenants are "contract-holders" and the landlord must keep the home "fit for human habitation".
   - The Cardiff and Swansea pages must say this. They must not copy the England wording (Landlord and Tenant Act 1985 / Homes (Fitness) Act 2018 / Awaab's Law).
6. **No duplicates and no dead links on the hub.** The screenshot repeats Nottingham and Canterbury twice. We only list cities that have a page.

## 3. URL structure (recommended)
- **Hub:** `/areas-we-cover/`, titled "Areas We Cover Across England & Wales". It groups cities by region (Yorkshire, North West, Midlands, North East, London, Wales).
- **City pages:** `/solicitors-bradford/`, `/solicitors-manchester/` and so on. This matches the live `/solicitors-halifax/` page and exactly matches the main search, "solicitors [city]".
- **Links in:**
  - Hub link in the footer and the main menu ("Areas We Cover").
  - Each city page links to the hub, to 2–3 nearby cities, and to every service page.
  - Each service page gets an "Areas we cover" strip.

## 4. Build method
- City pages use **one shared theme template**, `page-location.php`, which follows the Halifax page layout (hero, services grid, areas covered, how we work remotely, FAQ, CTA).
- The words for each city live in a data file, `inc/locations-data.php`, one entry per city. The design stays consistent and each page's copy stays unique.
- Rank Math title, description and focus keyword are set per page through the WordPress connection (REST API).
- **Needs SFTP to upload the template.** Today's IP (31.51.162.15) is NOT on the StackCP FTP allow-list. It needs adding (see the 18 Dec screenshot). The top bar fix needs the same access.

## 5. Cities

### Phase 1: 10 pages (Halifax already live)
| # | City | Region | Why |
|---|---|---|---|
| 1 | Bradford | West Yorkshire | Next to Halifax, big HDR and PI market |
| 2 | Leeds | West Yorkshire | Biggest Yorkshire city |
| 3 | Huddersfield | West Yorkshire | Close to Halifax (Kirklees) |
| 4 | Sheffield | South Yorkshire | "housing disrepair sheffield" **1,300/mo, KD 9 (Semrush 6 Nov)** |
| 5 | Manchester | North West | Huge market; covers Salford, Oldham, Rochdale, Bolton, Stockport |
| 6 | Liverpool | North West | Large social-housing market |
| 7 | Birmingham | West Midlands | "housing disrepair birmingham" **1,300/mo, KD 14 (Semrush 6 Nov)** |
| 8 | London | London | Hub-style page; borough pages later ("housing disrepair camden" **1,600/mo, KD 12**) |
| 9 | Newcastle | North East | Covers Gateshead and Sunderland |
| 10 | Cardiff | Wales | Wales coverage; Welsh HDR law |

### Phase 2 (after Phase 1 is indexed, about 6–8 weeks)
Wakefield, Hull, Nottingham, Leicester, Bristol, Coventry, Stoke-on-Trent, Preston, Bolton, Oldham, Rochdale, Swansea, Newport, Middlesbrough.

### Phase 3: London boroughs for housing disrepair
Camden, Tower Hamlets, Newham, Southwark, Lambeth, Hackney, Haringey, Brent.

## 6. Keywords per city
⚠️ **These are estimates, not Semrush data.** Semrush has 0 API units. Only the three marked "Semrush" above are real figures. When units return, check every keyword before it goes into a title (standing rule) and log it in `07_REPORTS/SEO/KEYWORD-TRACKER.md`.

Pattern used on every page (focus keyword first):
- `solicitors [city]`: focus keyword and H1
- `no win no fee solicitors [city]`
- `personal injury solicitors [city]` / `personal injury claims [city]`
- `housing disrepair [city]` / `housing disrepair solicitors [city]` / `housing disrepair claims [city]`
- `[council or housing association] disrepair claim`, for example "Incommunities disrepair claim"
- `car accident claims [city]` / `accident at work solicitors [city]`
- `solicitors [district]` for each district named on the page, for example "solicitors keighley"

## 7. Local research per Phase 1 city
⚠️ **These are draft facts. Check each one before publishing**, especially housing landlord names, which change.

**Bradford**
- **Districts:** Manningham, Shipley, Keighley, Bingley, Ilkley, Idle, Eccleshill, Great Horton, Little Horton, Bowling, Wibsey, Allerton, Girlington, Heaton, Thornton.
- **Landlords:** City of Bradford MDC; Incommunities.
- **Roads:** M606, M62, Canal Road, Leeds Road, A650, A647.
- **Hospitals and court:** Bradford Royal Infirmary, Airedale General; Bradford Combined Court Centre.
- **Image:** City Hall and City Park mirror pool.

**Leeds**
- **Districts:** Headingley, Harehills, Chapeltown, Beeston, Armley, Seacroft, Holbeck, Hyde Park, Roundhay, Morley, Pudsey, Horsforth, Bramley, Kirkstall.
- **Landlords:** Leeds City Council (council housing).
- **Roads:** M621, M1, A64, A61, Inner Ring Road, Armley Gyratory.
- **Hospitals and court:** LGI, St James's; Leeds Combined Court.
- **Image:** Leeds Town Hall or Corn Exchange.

**Huddersfield**
- **Districts:** Lockwood, Paddock, Birkby, Fartown, Marsh, Lindley, Dalton, Holmfirth, plus Dewsbury and Batley nearby.
- **Landlords:** Kirklees Council.
- **Roads:** M62, A62, A629, ring road.
- **Hospital:** Huddersfield Royal Infirmary.
- **Image:** railway station and St George's Square.

**Sheffield**
- **Districts:** Page Hall, Burngreave, Firth Park, Darnall, Parson Cross, Gleadless, Manor, Hillsborough, Crookes, Sharrow, Heeley.
- **Landlords:** Sheffield City Council.
- **Roads:** M1, Parkway, A61.
- **Hospitals:** Northern General, Royal Hallamshire.
- **Image:** Winter Garden or Peace Gardens.

**Manchester**
- **Districts:** Moss Side, Longsight, Rusholme, Hulme, Ancoats, Cheetham Hill, Gorton, Levenshulme, Wythenshawe, Didsbury, plus Salford, Stockport, Oldham, Rochdale, Bolton, Trafford nearby.
- **Landlords:** Manchester City Council, One Manchester, Wythenshawe Community Housing Group (check names).
- **Roads:** M60, Mancunian Way, A6, A34.
- **Hospitals and court:** MRI, Wythenshawe, Salford Royal; Manchester Civil Justice Centre.
- **Image:** Manchester Town Hall or city skyline.

**Liverpool**
- **Districts:** Anfield, Everton, Kensington, Toxteth, Walton, Wavertree, Speke, Garston, plus Kirkby and Bootle nearby.
- **Landlords:** Liverpool City Council, Torus, Riverside, Onward (check names).
- **Roads:** M62, A5036, Queens Drive.
- **Hospitals:** Royal Liverpool, Aintree.
- **Image:** Royal Liver Building and Pier Head.

**Birmingham**
- **Districts:** Aston, Handsworth, Small Heath, Sparkbrook, Bordesley Green, Erdington, Kingstanding, Selly Oak, Edgbaston, Moseley, Kings Heath, Sutton Coldfield.
- **Landlords:** Birmingham City Council (one of the UK's largest council landlords).
- **Roads:** M6 (Spaghetti Junction), M5, A38, A45.
- **Hospitals:** Queen Elizabeth, Heartlands.
- **Image:** Library of Birmingham or Bullring/Selfridges.

**London**
- **Boroughs:** Tower Hamlets, Newham, Southwark, Lambeth, Hackney, Camden, Islington, Haringey, Brent, Ealing, Croydon.
- **Landlords:** borough councils and large housing associations (Clarion, Peabody, L&Q; check names).
- **Content focus:** housing disrepair (damp and mould, Awaab's Law), pedestrian, cyclist and bus accidents.
- **Image:** Tower Bridge or Westminster.

**Newcastle**
- **Districts:** Byker, Walker, Benwell, Elswick, Fenham, Heaton, Jesmond, Gosforth, plus Gateshead and Sunderland nearby.
- **Landlords:** Newcastle City Council (check housing body).
- **Roads:** A1, A167, Tyne Tunnel, A19.
- **Hospital:** RVI.
- **Image:** Tyne Bridge.

**Cardiff**
- **Districts:** Splott, Grangetown, Butetown, Ely, Caerau, Llanrumney, Rumney, Roath, Canton, Cathays.
- **Landlords:** Cardiff Council.
- **Roads:** M4, A48, A470.
- **Hospital:** University Hospital of Wales.
- **Law:** Welsh HDR law (Renting Homes (Wales) Act).
- **Image:** Cardiff Castle or Wales Millennium Centre.

## 8. Page outline (each city)
1. **H1:** "Solicitors in [City]". Hero strap: "No Win No Fee claims for [City] & [County]".
2. **Intro**, about 120 words: who we help in [City] and how we work remotely from Halifax.
3. **"How we help people in [City]"**: H3 cards with a local line each, linking to the service page:
   - **Housing Disrepair:** local landlords and estates.
   - **Personal Injury.**
   - **Road Traffic Accidents:** local roads.
   - **Accidents at Work:** local industries.
   - **Military Claims:** local barracks or veterans, where relevant.
   - **Debt Recovery:** local businesses.
4. **"Areas we cover in and around [City]"**: the districts list, written as sentences.
5. **"How it works without visiting an office"**: phone, video, e-sign, and medicals arranged locally.
6. **Local FAQ** (4–5 questions, FAQPage schema):
   - "Do you have an office in [City]?" Honest answer: no, Halifax.
   - "Can you help [landlord] tenants?"
   - "Is there anything to pay with No Win No Fee?"
   - "How long do I have to claim?"
7. **CTA**, plus a links block to nearby cities and the hub.
8. **Schema:** `LegalService` (Halifax address, `areaServed` [City]) + `FAQPage` + `BreadcrumbList`.

## 9. Images (→ Codex)
- One iconic landmark image per city: 1600×900 hero plus a 600×400 card for the hub, WebP, under 150 KB.
- Use **licensed real photos** (Unsplash, Pexels, or Wikimedia with the credit recorded). AI images of real landmarks often look wrong, and people from those cities will notice.
- Codex can add a subtle brand-red overlay. No text baked into the images.
- Briefs IMG-021 to IMG-030 are added to `_IMAGE-HANDOFF/tasks.json` once Numan approves the city list.

## 10. Rollout & measurement
1. Numan approves the city list and URL style, and adds the Mac's IP to the FTP allow-list.
2. Build the template and hub, plus the **Bradford pilot page as a draft**. Numan reviews.
3. Publish the hub and Bradford, then the other 9 at about 2–3 a day.
4. Add the hub to the footer and menu; add "Areas we cover" strips on service pages; request indexing in GSC.
5. **Track in GSC each week:** impressions and clicks for queries containing city names. At 6–8 weeks, decide on Phase 2.
6. When Semrush units are back, run keyword checks on every city keyword and update the titles.
