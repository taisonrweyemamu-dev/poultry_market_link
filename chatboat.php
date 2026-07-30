<style>
/* 1. Animation ya duara kucheza cheza kwa nguvu zaidi */
@keyframes pulse-intense {
    0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(11, 81, 51, 0.7);
    }
    70% {
        transform: scale(1.1);
        box-shadow: 0 0 0 12px rgba(11, 81, 51, 0);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(11, 81, 51, 0);
    }
}

/* Muonekano mpya wa duara (Vipimo vimepunguzwa kutoka 65px hadi 55px) */
.floating-chatbot-btn {
    position: fixed; 
    bottom: 20px; 
    right: 20px; 
    width: 55px; 
    height: 55px; 
    background-color: #0b5133; 
    border-radius: 50%; 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    cursor: pointer; 
    z-index: 9999; 
    animation: pulse-intense 1.8s infinite;
    transition: all 0.3s ease;
}

.floating-chatbot-btn:hover {
    transform: scale(1.15);
    background-color: #1ba365;
}

/* 2. Animation ya vidoti vitatu vinavyopanda na kushuka (...) */
@keyframes bounce-dots {
    0%, 80%, 100% { 
        transform: translateY(0);
    }
    40% { 
        transform: translateY(-6px);
    }
}

.typing-dot {
    width: 6px;
    height: 6px;
    background-color: #555555;
    border-radius: 50%;
    display: inline-block;
    animation: bounce-dots 1.4s infinite ease-in-out both;
}

.typing-dot:nth-child(1) { animation-delay: -0.32s; }
.typing-dot:nth-child(2) { animation-delay: -0.16s; }
</style>

<div id="chatbot-launcher" class="floating-chatbot-btn" onclick="toggleChatbot()">
    <span style="font-size: 9.5px; color: #ffffff; font-weight: 800; letter-spacing: 0.5px; font-family: 'Segoe UI', Arial, sans-serif;">CHATBOT</span>
</div>

<div id="chatbot-box" style="display: none; position: fixed; bottom: 85px; right: 20px; width: 310px; height: 400px; background-color: #ffffff; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.15); border: 1px solid #eef2f0; flex-direction: column; z-index: 9999; overflow: hidden; font-family: 'Segoe UI', Arial, sans-serif;">
    
    <div style="background-color: #0b5133; color: #ffffff; padding: 12px 15px; display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 18px;">🐥</span>
            <div>
                <strong style="display: block; font-size: 14px;">Poultry Assistant</strong>
                <span style="font-size: 10px; color: #a3e2c9;">Msaada wa Papo Hapo</span>
            </div>
        </div>
        <span onclick="toggleChatbot()" style="cursor: pointer; font-size: 20px; font-weight: bold; line-height: 1;">&times;</span>
    </div>

    <div id="chat-messages" style="flex-grow: 1; padding: 15px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; background-color: #fcfdfd;">
        <div style="align-self: flex-start; background-color: #f1f6f3; color: #333333; padding: 10px 14px; border-radius: 0px 12px 12px 12px; max-width: 85%; font-size: 13px; line-height: 1.4; border: 1px solid #e2eee7;">
            Habari! Karibu Poultry Market Link. Ninaweza kukusaidia nini kuhusu kuku, kununua, au kuuza leo?
        </div>
    </div>

    <div style="padding: 10px; border-top: 1px solid #eef2f0; display: flex; gap: 8px; background-color: #ffffff;">
        <input type="text" id="chat-input" placeholder="Uliza lolote hapa..." onkeypress="handleKeyPress(event)" style="flex-grow: 1; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; outline: none; font-size: 13px;">
        <button onclick="sendChatMessage()" style="background-color: #1ba365; color: #ffffff; border: none; padding: 0 12px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px;">🚀</button>
    </div>
</div>

<script>
const botBrain = {
    // === 1. SALAMU NA UTANGULIZI (Maswali 1-10) ===
    "habari": "Salama! Karibu kwenye soko letu la kuku la Poultry Market Link. Ukitaka kununua nenda kwenye 'Listings', ukitaka kuuza jisajili kama Mfugaji.",
    "mambo": "Safi kabisa! Karibu, ninaweza kukusaidia nini leo kuhusu mifugo au matumizi ya mfumo?",
    "hello": "Hello! Welcome to Poultry Market Link. How can I help you today regarding chicken batches or market system?",
    "mkoje": "Sisi ni jukwaa linalowaunganisha wafugaji wa kuku moja kwa moja na wanunuzi bila madalali.",
    "hodi": "Karibu ndani! Uliza lolote kuhusu kuku, vifaranga, bei, au jinsi ya kutumia mfumo huu.",
    "shikamoo": "Marahaba! Karibu sana. Jukwaa letu linakusaidia kupata kuku bora au kuuza kuku wako kwa urahisi.",
    "wewe ni nani": "Mimi ni Poultry Assistant, mfumo wa kompyuta (chatbot) uliopo hapa kukusaidia kupata majibu ya haraka kuhusu soko letu.",
    "msaada": "Ninaweza kukusaidia kuhusu: aina za kuku (kienyeji, broiler, layers), vifaranga, chakula, chanjo, au jinsi ya kununua na kuuza.",
    "samahani": "Bila samahani! Niambie ni jambo gani unahitaji nikusaidie kwa sasa?",
    "asante": "Karibu sana! Kazi yangu ni kuhakikisha unapata huduma bora. Una swali lingine?",

    // === 2. JINSI YA KUTUMIA MFUMO / AKAUNTI (Maswali 11-25) ===
    "jinsi ya kusajili": "Bonyeza kitufe cha 'Jisajili hapa' kwenye ukurasa wa Login. Chagua kama wewe ni 'Farmer' (Mfugaji) au 'Buyer' (Mnunuzi) kisha jaza fomu.",
    "jisajili": "Kujisajili ni rahisi: nenda ukurasa wa login, gusa 'Jisajili hapa', jaza jina, namba ya simu, chagua jukumu lako (Farmer/Buyer) na nenosiri.",
    "akaunti": "Tuna aina mbili za akaunti: Akaunti ya Mfugaji (kwa ajili ya kuuza na kuweka kuku) na Akaunti ya Mnunuzi (kwa ajili ya kununua).",
    "login": "Ili uingie kwenye akaunti, nenda ukurasa wa 'Login', weka namba yako ya simu na password uliyotumia wakati wa kujisajili.",
    "password": "Kama umesahau nenosiri (password), tafadhali wasiliana na usimamizi kupitia ukurasa wa 'Contact' ili wakusaidie kuirudisha.",
    "farmer": "Akaunti ya Farmer (Mfugaji) inakupa fursa ya kuongeza kuku (Add Batch), kuhariri (Edit), na kufuta (Delete) mzigo wako sokoni.",
    "buyer": "Akaunti ya Buyer (Mnunuzi) inakuwezesha kuona soko, kuchagua kuku unaowataka na kuwaweka kwenye toroli (Add to Cart) ili ununue.",
    "mfugaji": "Kama wewe ni mfugaji, hakikisha umelogin ili uweze kuona sehemu ya 'Weka Kuku Wapya' kwenye ukurasa wa Listings.",
    "mnunuzi": "Kama wewe ni mnunuzi, unaweza kuona kuku wote kwenye ukurasa wa 'Listings' na kuwasiliana au kununua moja kwa moja.",
    "edit": "Ili kuhariri tangazo lako, login kama mfugaji, nenda 'Listings', kwenye kuku wako utaona kitufe cha 'Edit'. Gusa, badili taarifa kisha save.",
    "futa": "Ili kufuta kuku sokoni, gusa kitufe cha 'Delete' kwenye kuku wako katika ukurasa wa 'Listings' na uthibitishe baada ya sekunde 5.",
    "delete": "Kitufe cha Delete kinakuhitaji usubiri sekunde 5 kwa usalama kabla ya kubonyeza 'Confirm Delete' ili kuzuia kufuta kwa bahati mbaya.",
    "dashboard": "Dashboard ya mfugaji (farmer_dashboard.php) inakuonyesha muhtasari wa bidhaa ulizoweka sokoni na ripoti fupi za mifugo yako.",
    "soko": "Ukurasa wetu wa soko unaitwa 'Listings'. Hapa ndipo kuku wote waliopo kwa ajili ya kuuzwa wanapoonekana.",
    "listings": "Kwenye ukurasa wa Listings, unaweza kuona mikoa walipo kuku, umri wao (kwa wiki), idadi iliyopo, na bei kwa kila kuku mmoja.",

    // === 3. AINA ZA KUKU NA BREEEDS (Maswali 26-45) ===
    "kienyeji": "Kuku wa kienyeji wana ladha nzuri ya nyama na mayai, na wanatafutwa sana sokoni. Unaweza kuwapata kwenye ukurasa wa Listings.",
    "broiler": "Kuku wa nyama (Broilers) wanakuwa haraka sana (ndani ya wiki 4-6). Wafugaji wengi wanawauza wakiwa tayari kwa kuliwa.",
    "layers": "Kuku wa mayai (Layers) ni mradi mzuri wa muda mrefu. Wanaanza kutaga wakiwa na umri wa wiki 18 hadi 20.",
    "kuroiler": "Kuroiler ni kuku chotara wanaokua haraka kama broiler lakini wana ustahimilivu wa magonjwa kama kuku wa kienyeji.",
    "sasso": "Sasso ni kuku chotara wazuri sana kwa nyama na mayai. Wana rangi nyekundu na miili mikubwa.",
    "chotara": "Kuku chotara (Kuroiler, Sasso, n.k.) wanachanganya sifa nzuri za ukuaji wa haraka na uwezo wa kuhimili mazingira ya kienyeji.",
    "vifaranga": "Tuna wafugaji wanaouza vifaranga vya siku 1, wiki 2, au mwezi 1. Tumia sehemu ya Search kutafuta neno 'vifaranga'.",
    "majogoo": "Majogoo makubwa ya kienyeji au chotara yanapatikana kuelekea msimu wa sikukuu. Angalia bei zao kwenye soko la Listings.",
    "mitetea": "Mitetea (kuku jike changa) wanafaa sana kwa mtu anayetaka kuanza mradi wa kutaga mayai haraka.",
    "kuchi": "Kuku aina ya Kuchi wana miguu mirefu na miili mikubwa. Wanajulikana sana kwa uthabiti wao na wanapendwa kama kuku wa mapambo au nyama.",
    "malawi": "Kuku wa Malawi ni aina nyingine ya kuku wa kienyeji walioboreshwa wenye nyama nyingi na uwezo mzuri wa kutaga.",
    "brama": "Brahma ni kuku wakubwa sana wa kigeni wenye manyoya hadi miguuni. Mara nyingi hufugwa kama kuku wa mapambo.",
    "kienyeji wa kurembesha": "Kuku wa mapambo kama vile Silkie, Polish, au Brahma wanapatikana kwa wafugaji maalum kwenye mfumo wetu pindi wanapoweka matangazo.",
    "kuku wa nyama": "Kuku wa nyama (Broilers) wanahitaji uangalizi wa karibu wa chakula (Broiler Starter na Finisher) ili wafikishe uzito mkubwa kwa muda mfupi.",
    "kuku wa mayai": "Kuku wa mayai wanahitaji mwanga wa kutosha na chakula chenye madini ya chokaa (Calcium) kwa ajili ya maganda imara ya mayai.",
    "vifaranga vya broiler": "Wafugaji wengi huingiza vifaranga vya broiler kutoka makampuni makubwa. Unaweza kuwatafuta kwenye Listings mkoa wako.",
    "vifaranga vya kienyeji": "Vifaranga vya kienyeji vya mashine (incubator) au vya kuanguliwa na kuku vinapatikana kwa bei nafuu kuanzia TZS 1,000 hadi 1,500.",
    "kuku wazazi": "Kuku wazazi (Parent Stock) ni wale wanaofugwa maalum kwa ajili ya kuzalisha mayai ya kuangua vifaranga.",
    "Jogoo wa shamba": "Jogoo wa shamba (kienyeji safi) ndio wenye ladha halisi na bei yao huanzia TZS 15,000 hadi 25,000 kulingana na ukubwa.",
    "kuku wa nyama wanauzwa": "Kama unatafuta kuku wa nyama waliokomaa, nenda kwenye Listings na uandike neno 'Broiler' kwenye kisanduku cha kutafutia.",

    // === 4. BEI NA GHAHAMA (Maswali 46-55) ===
    "bei": "Bei za kuku hupangwa na wafugaji wenyewe bila kuingiliwa. Bei huonekana wazi chini ya picha ya kuku kwenye ukurasa wa Listings.",
    "bei ya kifaranga": "Vifaranga vya siku moja huanzia TZS 1,000 hadi 1,800 kulingana na aina (Kienyeji, Broiler, au Layers).",
    "bei ya broiler": "Kuku wa nyama (Broiler) waliokomaa kawaida hugharimu kati ya TZS 6,000 hadi TZS 8,000 kulingana na soko na eneo.",
    "bei ya kienyeji": "Kuku wa kienyeji waliokomaa hugharimu kati ya TZS 12,000 hadi TZS 25,000 kulingana na mkoa na uzito wake.",
    "bei ya layers": "Kuku wa mayai waliopo kwenye hatua ya kutaga (Point of Lay) kawaida hugharimu kati ya TZS 10,000 hadi TZS 13,000.",
    "punguzo": "Kama unanunua kuku wengi (kwa jumla), unaweza kuwasiliana na mfugaji kupitia namba yake ya simu ili kuomba punguzo la bei.",
    "jumla": "Ununuzi wa jumla (idadi kubwa) mara nyingi unakuwa na bei nafuu ikilinganishwa na kununua kuku mmoja mmoja.",
    "rejareja": "Bei za rejareja zinatumika kwa wanunuzi wa kuku wachache kwa ajili ya kitoweo cha nyumbani.",
    "ghali": "Bei zetu si ghali kwa sababu unanunua moja kwa moja kutoka kwa mkulima, hakuna gharama za dalali wa katikati.",
    "nafuu": "Ili kupata kuku wa bei nafuu zaidi, tumia sehemu ya soko na uangalie wafugaji waliopo karibu na eneo lako ili uokoe gharama za usafiri.",

    // === 5. MAHALI NA MIKOA (Maswali 56-65) ===
    "dodoma": "Tuna kuku wengi kutoka mkoa wa Dodoma. Andika 'Dodoma' kwenye kisanduku cha Search kwenye ukurasa wa Listings ili uwaone.",
    "dar es salaam": "Dar es Salaam ina soko kubwa la kuku wa nyama na mayai. Kwenye Listings utapata wafugaji waliopo Pugu, Kigamboni, Mbagala n.k.",
    "mwanza": "Wateja na wafugaji wa Mwanza mnaweza kupata na kuweka matangazo ya kuku kwa kuchagua eneo lenu kwenye fomu ya kuku.",
    "arusha": "Kuku wa kienyeji na chotara wanapatikana kwa wingi mkoani Arusha. Angalia ukurasa wa soko sasa hivi.",
    "mbeya": "Je, uko Mbeya? Unaweza kuchuja matangazo kwa kuandika 'Mbeya' kwenye sehemu ya utafutaji ili kupata bidhaa zilizo karibu nawe.",
    "morogoro": "Morogoro ni karibu na mkoa wa Dar, wafugaji wengi wa huko wanasambaza kuku wa kienyeji kwa bei nzuri sana.",
    "tanga": "Wafugaji wa Tanga wanaweka matangazo ya vifaranga na kuku wa kisasa. Tembelea ukurasa wetu wa soko uwaone.",
    "moshi": "Kuku wa Kilimanjaro/Moshi wanapatikana! Angalia Listings kujionea idadi na bei zilizowekwa na wafugaji wetu.",
    "mkoa": "Mfumo wetu unaruhusu wafugaji kutoka mikoa yote ya Tanzania kuweka bidhaa zao. Hakikisha unaangalia nguzo ya Location.",
    "karibu nami": "Ili kupata kuku walio karibu nawe, nenda kwenye soko (Listings) kisha andika jina la mkoa wako kwenye sehemu ya Search.",

    // === 6. CHAKULA NA LISHE (Maswali 66-75) ===
    "chakula cha kuku": "Kuku wanahitaji chakula bora chenye mchanganyiko wa mahindi, pumba, mashudu, na virutubisho (premix).",
    "starter": "Chakula cha Starter (Broiler au Layers Chick Starter) hupewa vifaranga kuanzia siku ya kwanza hadi wiki ya 3 au ya 4 ili kukuza miili na mifupa.",
    "growers": "Chakula cha Growers hupewa kuku wanaokua (kuku wa mayai) kuanzia wiki ya 9 hadi wiki ya 18 kabla hawajaanza kutaga.",
    "finisher": "Broiler Finisher ni chakula maalum cha kuku wa nyama kinachopewa kuanzia wiki ya 4 hadi wanapouawa ili kuwajaza nyama haraka.",
    "layers mash": "Layers Mash ni chakula cha kuku wanaotaga chenye madini mengi ya Calcium ili kuwasaidia kutoa mayai yenye maganda imara.",
    "pumba": "Pumba za mpunga au mahindi ni msingi mkubwa wa kutengeneza chakula cha kuku wa kienyeji nyumbani.",
    "vitamini": "Vitamini (kama Booster au Vitalyte) huwekwa kwenye maji ili kuwapa kuku nguvu, hamu ya kula, na kuwakinga na msongo wa mawazo (stress).",
    "majani": "Kuku wa kienyeji wanaweza kupewa majani mabichi (kama mchicha au amaranth) ili kupata mchanganyiko wa vitamini asilia.",
    "hydroponics": "Chakula cha majani ya kumeotesha (hydroponic fodder) ni mbadala mzuri wa kupunguza gharama za chakula cha kuku kwa asilimia 30.",
    "formula ya chakula": "Kutengeneza chakula cha kuku mwenyewe unahitaji: Mahindi (40%), Pumba (30%), Mashudu ya Alizeti (15%), Dagaa (10%), na Madini/Premix (5%).",

    // === 7. MAGONJWA NA CHANJO (Maswali 76-85) ===
    "magonjwa": "Magonjwa makuu ya kuku ni pamoja na Mdondo (Newcastle), Gumboro, Ndui ya kuku, Koksidiosis, Typhoid na Mafua (Coryza).",
    "chanjo": "Ratiba ya chanjo ni muhimu: Siku ya 7 (Mdondo), Siku ya 14 (Gumboro), Siku ya 21 (Gumboro ya pili), Wiki ya 4 (Mdondo wa pili), Wiki ya 6 (Ndui).",
    "mdondo": "Mdondo (Newcastle) ni ugonjwa hatari wa virusi. Kuku huzungusha shingo, huhara kijani na hufa kwa wingi. Hauna tiba, kinga yake ni chanjo tu.",
    "gumboro": "Gumboro hushambulia vifaranga. Vinajikunyata, vinahara majimaji meupe na vinalundana sehemu moja. Kinga yake ni chanjo ya Gumboro.",
    "ndui": "Ndui ya kuku (Fowl Pox) huleta vipele vyeusi kwenye macho, vilemba na maeneo yasiyo na manyoya. Kinga yake ni chanjo ya kuchoma kwenye bawa.",
    "mafua ya kuku": "Mafua (Infectious Coryza) huleta dalili kama macho kuvimba, kutoa kamasi, na kukohoa. Inatibika kwa kutumia viuavijasumu (Antibiotics).",
    "kuhara damu": "Kuhara damu (Coccidiosis) husababishwa na unyevu kwenye matandiko (lishe/vipandikizi). Inatibika kwa dawa za kundi la Sulfa (mfano: Amprolium).",
    "kuku wanakufa": "Kama kuku wanakufa kwa wingi kwa ghafla, tafadhali tengeneza mazingira ya usafi na uwahi kumwona daktari wa mifugo aliye karibu nawe.",
    "dawa": "Dawa za kuku zinagawanywa katika: Vitamini, Antibiotics (kwa magonjwa ya bakteria), na Coccidiostats (kwa kuhara damu).",
    "vifo": "Ili kuzuia vifo vya vifaranga, hakikisha hali ya joto la mzinga (brooder) iko sawa na usafi unazingatiwa wakati wote.",

    // === 8. UZALISHAJI NA UNUNUZI (Maswali 86-100) ===
    "jinsi ya kununua": "Ili ununue, hakikisha umesajiliwa kama 'Buyer'. Nenda kwenye 'Listings', gusa mzigo unaoutaka, kisha bonyeza 'Add to Cart' au wasiliana na mfugaji.",
    "cart": "Sehemu ya Cart inahifadhi kuku wote uliowachagua kwa ajili ya kununua kabla ya kukamilisha agizo lako.",
    "add to cart": "Kitufe cha 'Add to Cart' kinatumiwa na Wanunuzi (Buyers) kukusanya bidhaa wanazotaka kununua sokoni.",
    "usafiri": "Gharama za usafirishaji wa kuku mara nyingi zinajadiliwa kati ya mnunuzi na muuzaji (mfugaji) wakati wa kukamilisha biashara.",
    "malipo": "Mifumo ya malipo inaweza kufanyika kwa mikono (taslimu) wakati wa kupokea mzigo au kupitia mitandao ya simu kulingana na makubaliano yenu.",
    "uhakika": "Soko letu lina uhakika kwa sababu unawasiliana na mtu anayemiliki mzigo moja kwa moja bila kupitia kwa mtu wa tatu.",
    "mayai ya kuangua": "Mayai ya kuangua (fertilized eggs) yanatakiwa yatoke kwenye banda lenye jogoo bora (uwiano wa jogoo 1 kwa mitetea 8 hadi 10).",
    "mashine ya kuangua": "Mashine ya kuangulia (Incubator) inahitaji joto la nyuzi joto 37.5 hadi 37.8 za Selshiasi na unyevu (humidity) wa asilimia 50 hadi 60.",
    "joto la vifaranga": "Vifaranga vinahitaji joto la ziada (kwa kutumia taa au mkaa) kwa wiki 3 za mwanzo kwa sababu havijajiandaa na manyoya ya kutosha.",
    "banda la kuku": "Banda bora la kuku linatakiwa liingize hewa ya kutosha, lisiwe na unyevu, na liwe salama dhidi ya wanyama waharibifu kama panya au vicheche.",
    "matandiko": "Matandiko ya banda (shavings/randa za mbao) yanatakiwa yawe makavu wakati wote ili kuzuia harufu ya amonia na ugonjwa wa kuhara damu.",
    "faida ya kuku": "Ufugaji wa kuku una faida kubwa ikiwa utadhibiti vifo vya vifaranga, utatumia chakula cha bei nafuu na utatumia soko hili la Poultry Market Link.",
    "soko la mayai": "Mayai ya kuku wa kienyeji yana soko kubwa na bei yake ni kubwa kuliko mayai ya kisasa ya vishada (layers).",
    "mawasiliano": "Unaweza kuwasiliana nasi kwa usaidizi wa kiufundi kupitia fomu iliyopo kwenye ukurasa wa 'Contact' au barua pepe yetu rasmi.",
    "asante kwa msaada": "Karibu sana! Endelea kufurahia huduma za Poultry Market Link. Uhitaji wako ndio kipaumbele chetu! 🐥",
    "ahsante":" Karibu sana! Endelea kufurahia huduma za Poultry Market Link. Jisikie huru Kuuliza Swali Lingne"
};

function toggleChatbot() {
    const chatBox = document.getElementById('chatbot-box');
    if (chatBox.style.display === 'none' || chatBox.style.display === '') {
        chatBox.style.display = 'flex';
    } else {
        chatBox.style.display = 'none';
    }
}

function handleKeyPress(event) {
    if (event.key === 'Enter') {
        sendChatMessage();
    }
}

function sendChatMessage() {
    const inputField = document.getElementById('chat-input');
    const userText = inputField.value.trim();
    
    if (userText === '') return;
    
    const messagesContainer = document.getElementById('chat-messages');
    
    // 1. Sukuma ujumbe wa mtumiaji
    const userDiv = document.createElement('div');
    userDiv.style.alignSelf = 'flex-end';
    userDiv.style.backgroundColor = '#0b5133';
    userDiv.style.color = '#ffffff';
    userDiv.style.padding = '9px 13px';
    userDiv.style.borderRadius = '12px 12px 0px 12px';
    userDiv.style.maxWidth = '85%';
    userDiv.style.fontSize = '13px';
    userDiv.style.lineHeight = '1.4';
    userDiv.innerText = userText;
    messagesContainer.appendChild(userDiv);
    
    inputField.value = ''; 
    messagesContainer.scrollTop = messagesContainer.scrollHeight; 
    
    // 2. ONGEZA KIASHIRIA CHA KUTYPE (Vidoti vinavyocheza)
    const typingIndicatorDiv = document.createElement('div');
    typingIndicatorDiv.id = 'bot-typing-indicator';
    typingIndicatorDiv.style.alignSelf = 'flex-start';
    typingIndicatorDiv.style.backgroundColor = '#eef2f0';
    typingIndicatorDiv.style.padding = '10px 16px';
    typingIndicatorDiv.style.borderRadius = '0px 12px 12px 12px';
    typingIndicatorDiv.style.display = 'flex';
    typingIndicatorDiv.style.gap = '4px';
    typingIndicatorDiv.style.alignItems = 'center';
    typingIndicatorDiv.innerHTML = '<span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span>';
    messagesContainer.appendChild(typingIndicatorDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;

    // 3. Baada ya sekunde 1.2, fanya kama bot imemaliza kutype na ulete jibu halisi
    setTimeout(() => {
        // Ondoa kile kiashiria cha vidoti kwanza
        const indicator = document.getElementById('bot-typing-indicator');
        if (indicator) indicator.remove();

        const botDiv = document.createElement('div');
        botDiv.style.alignSelf = 'flex-start';
        botDiv.style.backgroundColor = '#f1f6f3';
        botDiv.style.color = '#333333';
        botDiv.style.padding = '9px 13px';
        botDiv.style.borderRadius = '0px 12px 12px 12px';
        botDiv.style.maxWidth = '85%';
        botDiv.style.fontSize = '13px';
        botDiv.style.lineHeight = '1.4';
        botDiv.style.border = '1px solid #e2eee7';
        
        let cleanInput = userText.toLowerCase();
        let foundResponse = false;
        
        for (let key in botBrain) {
            if (cleanInput.includes(key)) {
                botDiv.innerText = botBrain[key];
                foundResponse = true;
                break;
            }
        }
        
        if (!foundResponse) {
            botDiv.innerHTML = "Samahani, sijaelewa vizuri swali lako. Unaweza kujaribu kuuliza kuhusu 'kienyeji', 'vifaranga', 'kununua', au 'kuuza'. Kama unahitaji msaada, tafadhali <a href='contact.php' style='color: #1ba365; font-weight: 700; text-decoration: underline;'>Bonyeza Hapa</a> wasiliana nasi.";
        }
        
        messagesContainer.appendChild(botDiv);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }, 1200); // Inasubiri sekunde 1.2 ikionyesha vidoti kabla ya kutoa jibu
}
</script>