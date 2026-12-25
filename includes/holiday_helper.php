<?php
/**
 * Bihar Official Holiday & Festival Calendar Helper (2026-2027)
 * Covers Govt of Bihar, Civil Courts (Saran/Chapra), Banks (NI Act), and Major Festivals/Fairs.
 * Reference: https://patnahighcourt.gov.in/PDF/CALENDAR/CIVIL_CAL2026.jpg
 */

function getBiharHolidays2026() {
    return [
        // January 2026
        ['date' => '2026-01-01', 'name' => 'New Year\'s Day', 'name_hi' => 'नव वर्ष दिवस', 'type' => ['COURT', 'BANK'], 'desc' => 'Civil Courts & Bank Holiday', 'desc_hi' => 'व्यवहार न्यायालय एवं बैंक अवकाश'],
        ['date' => '2026-01-05', 'name' => 'Guru Govind Singh Jayanti', 'name_hi' => 'गुरु गोविन्द सिंह जयन्ती', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => '359th Prakash Parv', 'desc_hi' => '359वां प्रकाश पर्व'],
        ['date' => '2026-01-14', 'name' => 'Makar Sankranti', 'name_hi' => 'मकर संक्रांति', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Harvest festival & Doriganj Sangam Snan', 'desc_hi' => 'फसल पर्व एवं डोरीगंज संगम स्नान'],
        ['date' => '2026-01-23', 'name' => 'Basant Panchami / Saraswati Puja', 'name_hi' => 'बसंत पंचमी / सरस्वती पूजा', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Goddess Saraswati Puja', 'desc_hi' => 'माँ सरस्वती पूजनोत्सव'],
        ['date' => '2026-01-24', 'name' => 'Karpoori Thakur Jayanti', 'name_hi' => 'जननायक कर्पूरी ठाकुर जयन्ती', 'type' => ['GOVT', 'COURT'], 'desc' => 'Bihar State Holiday', 'desc_hi' => 'बिहार राजकीय अवकाश'],
        ['date' => '2026-01-26', 'name' => 'Republic Day', 'name_hi' => 'गणतंत्र दिवस', 'type' => ['GOVT', 'COURT', 'BANK'], 'desc' => 'National Holiday (Gazetted)', 'desc_hi' => 'राष्ट्रीय राजपत्रित अवकाश'],

        // February 2026
        ['date' => '2026-02-01', 'name' => 'Sant Ravidas Jayanti', 'name_hi' => 'संत रविदास जयन्ती', 'type' => ['GOVT', 'COURT'], 'desc' => 'Gazetted Holiday', 'desc_hi' => 'राजपत्रित अवकाश'],
        ['date' => '2026-02-15', 'name' => 'Maha Shivratri', 'name_hi' => 'महाशिवरात्रि', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Silhauri & Dharmnath Mandir Fair', 'desc_hi' => 'सिल्हौरी एवं धर्मनाथ मंदिर मेला'],
        ['date' => '2026-02-19', 'name' => 'Shab-e-Barat', 'name_hi' => 'शब-ए-बरात', 'type' => ['GOVT', 'COURT', 'FESTIVAL'], 'desc' => 'State Holiday', 'desc_hi' => 'राजकीय अवकाश'],

        // March 2026
        ['date' => '2026-03-03', 'name' => 'Holika Dahan', 'name_hi' => 'होलिका दहन', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Holi Festival Eve', 'desc_hi' => 'होली पर्व पूर्व संध्या'],
        ['date' => '2026-03-04', 'name' => 'Holi (Dhulandi)', 'name_hi' => 'होली', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Festival of Colors', 'desc_hi' => 'रंगों का महापर्व'],
        ['date' => '2026-03-05', 'name' => 'Holi Vacation (Courts)', 'name_hi' => 'होली अवकाश (न्यायालय)', 'type' => ['COURT'], 'desc' => 'Civil Court Holi Break', 'desc_hi' => 'व्यवहार न्यायालय होली अवकाश'],
        ['date' => '2026-03-20', 'name' => 'Eid-ul-Fitr (Ramazan)', 'name_hi' => 'ईद-उल-फितर (अलविदा जुमा)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Eid Celebration', 'desc_hi' => 'ईद का त्योहार'],
        ['date' => '2026-03-22', 'name' => 'Bihar Diwas', 'name_hi' => 'बिहार दिवस', 'type' => ['GOVT', 'COURT', 'BANK'], 'desc' => 'Statehood Day of Bihar (1912)', 'desc_hi' => 'बिहार स्थापना दिवस (1912)'],
        ['date' => '2026-03-27', 'name' => 'Ram Navami', 'name_hi' => 'रामनवमी', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Lord Rama Janmotsav', 'desc_hi' => 'प्रभु श्रीराम जन्मोत्सव'],
        ['date' => '2026-03-31', 'name' => 'Mahavir Jayanti', 'name_hi' => 'महावीर जयन्ती', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Jain Tirthankar Janma Kalyanak', 'desc_hi' => 'जैन तीर्थंकर जन्म कल्याणक'],

        // April 2026
        ['date' => '2026-04-01', 'name' => 'Annual Bank Account Closing', 'name_hi' => 'वार्षिक बैंक लेखा बंदी', 'type' => ['BANK'], 'desc' => 'Commercial Banks Closing Day (NI Act)', 'desc_hi' => 'वाणिज्यिक बैंक लेखा बंदी दिवस'],
        ['date' => '2026-04-03', 'name' => 'Good Friday', 'name_hi' => 'गुड फ्राइडे', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Christian Sacred Holiday', 'desc_hi' => 'ईसाई धार्मिक अवकाश'],
        ['date' => '2026-04-14', 'name' => 'Dr. B. R. Ambedkar Jayanti', 'name_hi' => 'डॉ. बी.आर. अम्बेडकर जयन्ती', 'type' => ['GOVT', 'COURT', 'BANK'], 'desc' => 'Architect of Indian Constitution', 'desc_hi' => 'संविधान निर्माता अम्बेडकर जयन्ती'],
        ['date' => '2026-04-23', 'name' => 'Veer Kunwar Singh Vijayotsav', 'name_hi' => 'वीर कुंवर सिंह विजयोत्सव', 'type' => ['GOVT', 'COURT'], 'desc' => '1857 Freedom Hero Celebration', 'desc_hi' => '1857 स्वतंत्रता संग्राम विजयोत्सव'],

        // May 2026
        ['date' => '2026-05-01', 'name' => 'May Day / Labour Day', 'name_hi' => 'मई दिवस / मजदूर दिवस', 'type' => ['COURT', 'BANK'], 'desc' => 'International Workers Day', 'desc_hi' => 'अंतर्राष्ट्रीय श्रमिक दिवस'],
        ['date' => '2026-05-27', 'name' => 'Eid-ul-Zoha (Bakrid)', 'name_hi' => 'ईद-उल-जुहा (बकरीद)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Islamic Festival of Sacrifice', 'desc_hi' => 'बकरीद पर्व'],
        ['date' => '2026-05-31', 'name' => 'Buddha Purnima', 'name_hi' => 'बुद्ध पूर्णिमा', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Lord Buddha Enlightenment Day', 'desc_hi' => 'भगवान बुद्ध ज्ञानोदय दिवस'],

        // June 2026
        ['date' => '2026-06-01', 'name' => 'Civil Courts Annual Summer Vacation Begins', 'name_hi' => 'व्यवहार न्यायालय ग्रीष्मकालीन अवकाश प्रारंभ', 'type' => ['COURT'], 'desc' => 'Annual Summer Recess for Subordinate Courts', 'desc_hi' => 'अधीनस्थ न्यायालयों का ग्रीष्मकालीन अवकाश'],
        ['date' => '2026-06-25', 'name' => 'Muharram (Tazia)', 'name_hi' => 'मोहर्रम (ताजिया)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Youm-e-Ashura', 'desc_hi' => 'यौम-ए-आशूरा'],

        // July 2026
        ['date' => '2026-07-26', 'name' => 'Saran Index & OfferPlant Foundation Day', 'name_hi' => 'सारण इंडेक्स एवं ऑफ़रप्लांट स्थापना दिवस', 'type' => ['COMMEMORATIVE'], 'desc' => 'Incorporation Milestone (26 July 2017)', 'desc_hi' => 'स्थापना दिवस (26 जुलाई 2017)'],

        // August 2026
        ['date' => '2026-08-15', 'name' => 'Independence Day', 'name_hi' => 'स्वतंत्रता दिवस', 'type' => ['GOVT', 'COURT', 'BANK'], 'desc' => 'National Holiday (Gazetted)', 'desc_hi' => 'राष्ट्रीय राजपत्रित अवकाश'],
        ['date' => '2026-08-25', 'name' => 'Chehallum', 'name_hi' => 'चेहल्लुम', 'type' => ['GOVT', 'COURT', 'FESTIVAL'], 'desc' => 'State Holiday', 'desc_hi' => 'राजकीय अवकाश'],
        ['date' => '2026-08-28', 'name' => 'Raksha Bandhan', 'name_hi' => 'रक्षा बंधन', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Festival of Sibling Bond', 'desc_hi' => 'भाई-बहन के स्नेह का पर्व'],

        // September 2026
        ['date' => '2026-09-04', 'name' => 'Shri Krishna Janmashtami', 'name_hi' => 'श्री कृष्ण जन्माष्टमी', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Lord Krishna Birth Celebration', 'desc_hi' => 'श्री कृष्ण जन्मोत्सव'],
        ['date' => '2026-09-17', 'name' => 'Vishwakarma Puja', 'name_hi' => 'विश्वकर्मा पूजा / अनंत चतुर्दशी', 'type' => ['GOVT', 'COURT', 'FESTIVAL'], 'desc' => 'Divine Architect Worship', 'desc_hi' => 'भगवान विश्वकर्मा पूजन'],

        // October 2026
        ['date' => '2026-10-02', 'name' => 'Mahatma Gandhi Jayanti', 'name_hi' => 'महात्मा गांधी जयन्ती', 'type' => ['GOVT', 'COURT', 'BANK'], 'desc' => 'Father of the Nation Birthday', 'desc_hi' => 'राष्ट्रपिता महात्मा गांधी जयन्ती'],
        ['date' => '2026-10-18', 'name' => 'Durga Puja (Maha Saptami)', 'name_hi' => 'दुर्गा पूजा (महा सप्तमी)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Navratri Grand Puja / Ami Mandir', 'desc_hi' => 'शारदीय नवरात्रि एवं आमी मंदिर दर्शन'],
        ['date' => '2026-10-19', 'name' => 'Maha Ashtami / Navami', 'name_hi' => 'महाअष्टमी / महानवमी', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Durga Puja Celebrations', 'desc_hi' => 'दुर्गा पूजा महाअष्टमी व नवमी'],
        ['date' => '2026-10-20', 'name' => 'Vijaya Dashami (Dussehra)', 'name_hi' => 'विजयादशमी (दशहरा)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Victory of Good over Evil (Dussehra Mela)', 'desc_hi' => 'असत्य पर सत्य की विजय (दशहरा मेला)'],
        ['date' => '2026-10-21', 'name' => 'Durga Puja Vacation (Courts)', 'name_hi' => 'दुर्गा पूजा न्यायालय अवकाश', 'type' => ['COURT'], 'desc' => 'Civil Courts Autumn Vacation', 'desc_hi' => 'व्यवहार न्यायालय शरदकालीन अवकाश'],

        // November 2026
        ['date' => '2026-11-08', 'name' => 'Diwali (Deepawali)', 'name_hi' => 'दीपावली (दिवाली)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Festival of Lights & Lakshmi Puja', 'desc_hi' => 'प्रकाश एवं महालक्ष्मी पूजन पर्व'],
        ['date' => '2026-11-09', 'name' => 'Govardhan Puja / Chitragupta Puja', 'name_hi' => 'गोवर्धन पूजा / चित्रगुप्त पूजा', 'type' => ['GOVT', 'COURT', 'FESTIVAL'], 'desc' => 'Annakoot & Chitragupta Puja', 'desc_hi' => 'अन्नकूट एवं चित्रगुप्त पूजा'],
        ['date' => '2026-11-10', 'name' => 'Bhai Dooj', 'name_hi' => 'भैया दूज', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Bhaiya Dooj Festival', 'desc_hi' => 'भैया दूज पर्व'],
        ['date' => '2026-11-14', 'name' => 'Chhath Puja (Kharna)', 'name_hi' => 'छठ पूजा (खरना)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Maha Parv of Sun Worship in Bihar', 'desc_hi' => 'बिहार का महापर्व छठ (खरना)'],
        ['date' => '2026-11-15', 'name' => 'Chhath Puja (Evening Arghya)', 'name_hi' => 'छठ पूजा (संध्या अर्घ्य)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Offerings at Ganga & Gandak Ghats', 'desc_hi' => 'गंगा एवं गंडक घाटों पर संध्या अर्घ्य'],
        ['date' => '2026-11-16', 'name' => 'Chhath Puja (Morning Arghya)', 'name_hi' => 'छठ पूजा (प्रातः अर्घ्य / पारण)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Completion of Chhath Vrat', 'desc_hi' => 'उदीयमान सूर्य को अर्घ्य एवं पारण'],
        ['date' => '2026-11-24', 'name' => 'Guru Nanak Jayanti / Kartik Purnima', 'name_hi' => 'गुरु नानक जयन्ती / कार्तिक पूर्णिमा', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Sonpur Mela Inauguration & Holy Snan', 'desc_hi' => 'सोनपुर मेला प्रारंभ एवं कार्तिक पूर्णिमा स्नान'],

        // December 2026
        ['date' => '2026-12-03', 'name' => 'Dr. Rajendra Prasad Jayanti', 'name_hi' => 'देशरत्न डॉ. राजेन्द्र प्रसाद जयन्ती', 'type' => ['GOVT', 'COURT'], 'desc' => 'First President of India (Saran Pride)', 'desc_hi' => 'भारत के प्रथम राष्ट्रपति (सारण गौरव)'],
        ['date' => '2026-12-25', 'name' => 'Christmas Day', 'name_hi' => 'क्रिसमस दिवस', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Birth of Jesus Christ (Gazetted)', 'desc_hi' => 'क्रिसमस महापर्व (राजपत्रित अवकाश)'],
        ['date' => '2026-12-26', 'name' => 'Civil Courts Winter Vacation Begins', 'name_hi' => 'व्यवहार न्यायालय शीतकालीन अवकाश प्रारंभ', 'type' => ['COURT'], 'desc' => 'Winter Recess till New Year', 'desc_hi' => 'नव वर्ष तक न्यायालय शीतकालीन अवकाश']
    ];
}

function getBiharHolidays2027() {
    return [
        // January 2027
        ['date' => '2027-01-01', 'name' => 'New Year\'s Day', 'name_hi' => 'नव वर्ष दिवस', 'type' => ['COURT', 'BANK', 'FESTIVAL'], 'desc' => 'New Year 2027 (Patna High Court & Civil Courts Holiday)', 'desc_hi' => 'नव वर्ष 2027 (न्यायालय एवं बैंक अवकाश)'],
        ['date' => '2027-01-14', 'name' => 'Makar Sankranti', 'name_hi' => 'मकर संक्रांति', 'type' => ['COURT', 'FESTIVAL'], 'desc' => 'Harvest Festival & Doriganj Ganga-Gandak Sangam Snan', 'desc_hi' => 'मकर संक्रान्ति एवं डोरीगंज संगम स्नान'],
        ['date' => '2027-01-15', 'name' => 'Guru Govind Singh Jayanti', 'name_hi' => 'गुरु गोविन्द सिंह जयन्ती', 'type' => ['GOVT', 'COURT', 'FESTIVAL'], 'desc' => 'Prakash Parv Celebration', 'desc_hi' => 'प्रकाश पर्व उत्सव'],
        ['date' => '2027-01-24', 'name' => 'Shab-e-Barat*', 'name_hi' => 'शब-ए-बरात*', 'type' => ['GOVT', 'FESTIVAL'], 'desc' => 'Night of Forgiveness (State Govt Holiday)', 'desc_hi' => 'शब-ए-बरात (राजकीय अवकाश)'],
        ['date' => '2027-01-26', 'name' => 'Republic Day', 'name_hi' => 'गणतंत्र दिवस', 'type' => ['GOVT', 'COURT', 'BANK'], 'desc' => 'National Holiday (Gazetted)', 'desc_hi' => 'राष्ट्रीय राजपत्रित अवकाश'],

        // February 2027
        ['date' => '2027-02-11', 'name' => 'Basant Panchami / Saraswati Puja', 'name_hi' => 'बसंत पंचमी / सरस्वती पूजा', 'type' => ['GOVT', 'COURT', 'FESTIVAL'], 'desc' => 'Goddess Saraswati Puja & Spring Festival', 'desc_hi' => 'माँ सरस्वती पूजा एवं बसंत उत्सव'],
        ['date' => '2027-02-12', 'name' => 'Local Holiday (Patna High Court)', 'name_hi' => 'स्थानीय अवकाश (पटना उच्च न्यायालय)', 'type' => ['COURT'], 'desc' => 'Patna High Court Local Holiday', 'desc_hi' => 'पटना उच्च न्यायालय स्थानीय अवकाश'],
        ['date' => '2027-02-20', 'name' => 'Sant Ravidas Jayanti', 'name_hi' => 'संत रविदास जयन्ती', 'type' => ['GOVT'], 'desc' => 'Bihar State Govt Holiday', 'desc_hi' => 'बिहार राजकीय अवकाश'],

        // March 2027
        ['date' => '2027-03-06', 'name' => 'Maha Shivratri', 'name_hi' => 'महाशिवरात्रि', 'type' => ['GOVT', 'COURT', 'FESTIVAL'], 'desc' => 'Silhauri & Baba Dharmnath Mandir Fair', 'desc_hi' => 'सिल्हौरी एवं बाबा धर्मनाथ मंदिर मेला'],
        ['date' => '2027-03-10', 'name' => 'Eid-ul-Fitr (Ramazan)*', 'name_hi' => 'ईद-उल-फितर*', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Eid Celebration (Subject to Moon Sighting)', 'desc_hi' => 'ईद का पावन पर्व (चांद के अनुसार)'],
        ['date' => '2027-03-11', 'name' => 'Eid-ul-Fitr / Court Holiday', 'name_hi' => 'ईद-उल-फितर (न्यायालय अवकाश)', 'type' => ['COURT', 'FESTIVAL'], 'desc' => 'Patna High Court & Subordinate Courts Holiday', 'desc_hi' => 'न्यायालय अवकाश'],
        ['date' => '2027-03-22', 'name' => 'Bihar Diwas', 'name_hi' => 'बिहार दिवस', 'type' => ['GOVT', 'COURT', 'BANK'], 'desc' => 'Statehood Day of Bihar (1912)', 'desc_hi' => 'बिहार स्थापना दिवस (1912)'],
        ['date' => '2027-03-23', 'name' => 'Holi (Dhulandi)', 'name_hi' => 'होली', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Festival of Colors (Day 1)', 'desc_hi' => 'रंगों का महापर्व होली (प्रथम दिवस)'],
        ['date' => '2027-03-24', 'name' => 'Holi (2nd Day)', 'name_hi' => 'होली (द्वितीय दिवस)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Festival of Colors (Day 2)', 'desc_hi' => 'होली अवकाश (द्वितीय दिवस)'],
        ['date' => '2027-03-26', 'name' => 'Good Friday', 'name_hi' => 'गुड फ्राइडे', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Christian Sacred Holiday', 'desc_hi' => 'ईसाई धार्मिक अवकाश'],

        // April 2027
        ['date' => '2027-04-01', 'name' => 'Annual Bank Account Closing', 'name_hi' => 'वार्षिक बैंक लेखा बंदी', 'type' => ['BANK'], 'desc' => 'Commercial Banks Closing Day (NI Act 1881)', 'desc_hi' => 'वाणिज्यिक बैंक लेखा बंदी दिवस (NI Act)'],
        ['date' => '2027-04-14', 'name' => 'Dr. B.R. Ambedkar Jayanti / Chaitra Sankranti', 'name_hi' => 'डॉ. अम्बेडकर जयन्ती / चैत्र संक्रान्ति', 'type' => ['GOVT', 'COURT', 'BANK'], 'desc' => 'Ambedkar Jayanti & Samrat Ashok Ashtami', 'desc_hi' => 'डॉ. बी.आर. अम्बेडकर जयन्ती एवं सम्राट अशोक अष्टमी'],
        ['date' => '2027-04-15', 'name' => 'Sri Ram Navami', 'name_hi' => 'श्री रामनवमी', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Lord Rama Janmotsav', 'desc_hi' => 'प्रभु श्रीराम जन्मोत्सव'],
        ['date' => '2027-04-19', 'name' => 'Mahavir Jayanti', 'name_hi' => 'महावीर जयन्ती', 'type' => ['GOVT', 'BANK', 'FESTIVAL'], 'desc' => 'Jain Tirthankar Janma Kalyanak', 'desc_hi' => 'जैन तीर्थंकर जन्म कल्याणक'],
        ['date' => '2027-04-23', 'name' => 'Veer Kunwar Singh Jayanti', 'name_hi' => 'वीर कुंवर सिंह जयन्ती', 'type' => ['GOVT'], 'desc' => '1857 Freedom Hero Celebration', 'desc_hi' => '1857 स्वतंत्रता संग्राम विजयोत्सव'],

        // May 2027
        ['date' => '2027-05-01', 'name' => 'May Day / Labour Day', 'name_hi' => 'मई दिवस / मजदूर दिवस', 'type' => ['GOVT', 'BANK'], 'desc' => 'International Workers Day', 'desc_hi' => 'अंतर्राष्ट्रीय श्रमिक दिवस'],
        ['date' => '2027-05-14', 'name' => 'Janaki Navami', 'name_hi' => 'जानकी नवमी', 'type' => ['GOVT', 'FESTIVAL'], 'desc' => 'Goddess Sita Janmotsav (State Holiday)', 'desc_hi' => 'माँ जानकी जन्मोत्सव (राजकीय अवकाश)'],
        ['date' => '2027-05-17', 'name' => 'Eid-ul-Zuha (Bakrid)*', 'name_hi' => 'ईद-उल-जुहा (बकरीद)*', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Festival of Sacrifice (Subject to Moon Sighting)', 'desc_hi' => 'बकरीद पर्व (चांद के अनुसार)'],
        ['date' => '2027-05-20', 'name' => 'Buddha Purnima', 'name_hi' => 'बुद्ध पूर्णिमा', 'type' => ['GOVT', 'BANK', 'FESTIVAL'], 'desc' => 'Lord Buddha Enlightenment Day', 'desc_hi' => 'भगवान बुद्ध ज्ञानोदय दिवस'],
        ['date' => '2027-05-24', 'name' => 'Patna High Court Summer Vacation Begins', 'name_hi' => 'पटना उच्च न्यायालय ग्रीष्मकालीन अवकाश प्रारंभ', 'type' => ['COURT'], 'desc' => 'Annual Vacation (24 May – 20 June 2027)', 'desc_hi' => 'वार्षिक ग्रीष्मकालीन अवकाश (24 मई – 20 जून)'],

        // June 2027
        ['date' => '2027-06-16', 'name' => 'Muharram*', 'name_hi' => 'मोहर्रम*', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Youm-e-Ashura (Subject to Moon Sighting)', 'desc_hi' => 'यौम-ए-आशूरा (चांद के अनुसार)'],
        ['date' => '2027-06-18', 'name' => 'Kabir Jayanti', 'name_hi' => 'संत कबीर जयन्ती', 'type' => ['GOVT'], 'desc' => 'Bihar State Govt Holiday', 'desc_hi' => 'बिहार राजकीय अवकाश'],

        // July 2027
        ['date' => '2027-07-25', 'name' => 'Chehallum*', 'name_hi' => 'चेहल्लुम*', 'type' => ['GOVT', 'FESTIVAL'], 'desc' => 'State Holiday (Subject to Moon Sighting)', 'desc_hi' => 'राजकीय अवकाश'],
        ['date' => '2027-07-26', 'name' => 'Saran Index & OfferPlant Foundation Day', 'name_hi' => 'सारण इंडेक्स एवं ऑफ़रप्लांट स्थापना दिवस', 'type' => ['COMMEMORATIVE'], 'desc' => 'Incorporation Milestone (26 July 2017)', 'desc_hi' => 'स्थापना दिवस (26 जुलाई 2017)'],

        // August 2027
        ['date' => '2027-08-15', 'name' => 'Independence Day & Hazrat Md. Birthday*', 'name_hi' => 'स्वतंत्रता दिवस एवं ईद-ए-मिलाद*', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'National Holiday & Fatiha Dwaz-Dahum', 'desc_hi' => 'स्वतंत्रता दिवस एवं फातिहा द्वाज-दहुम'],
        ['date' => '2027-08-17', 'name' => 'Raksha Bandhan', 'name_hi' => 'रक्षा बंधन', 'type' => ['COURT', 'FESTIVAL'], 'desc' => 'Festival of Sibling Bond', 'desc_hi' => 'रक्षा बंधन पर्व'],
        ['date' => '2027-08-25', 'name' => 'Sri Krishna Janmashtami', 'name_hi' => 'श्री कृष्ण जन्माष्टमी', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Lord Krishna Birth Celebration', 'desc_hi' => 'श्री कृष्ण जन्मोत्सव'],

        // September 2027
        ['date' => '2027-09-04', 'name' => 'Ganesh Chaturthi', 'name_hi' => 'गणेश चतुर्थी', 'type' => ['COURT', 'FESTIVAL'], 'desc' => 'Lord Ganesha Festival', 'desc_hi' => 'श्री गणेश चतुर्थी पर्व'],
        ['date' => '2027-09-17', 'name' => 'Vishwakarma Puja', 'name_hi' => 'विश्वकर्मा पूजा', 'type' => ['FESTIVAL'], 'desc' => 'Divine Architect Worship', 'desc_hi' => 'भगवान विश्वकर्मा पूजन'],

        // October 2027
        ['date' => '2027-10-01', 'name' => 'Kalash Sthapana', 'name_hi' => 'कलश स्थापना', 'type' => ['COURT', 'FESTIVAL'], 'desc' => 'Sharadiya Navratri Commencement', 'desc_hi' => 'शारदीय नवरात्रि कलश स्थापना'],
        ['date' => '2027-10-02', 'name' => 'Mahatma Gandhi Jayanti', 'name_hi' => 'महात्मा गांधी जयन्ती', 'type' => ['GOVT', 'COURT', 'BANK'], 'desc' => 'Father of the Nation Birthday', 'desc_hi' => 'राष्ट्रपिता महात्मा गांधी जयन्ती'],
        ['date' => '2027-10-06', 'name' => 'Durga Puja (Maha Saptami)', 'name_hi' => 'दुर्गा पूजा (महा सप्तमी)', 'type' => ['GOVT', 'COURT', 'FESTIVAL'], 'desc' => 'Navratri Grand Puja / Ami Mandir', 'desc_hi' => 'शारदीय नवरात्रि एवं आमी मंदिर दर्शन'],
        ['date' => '2027-10-07', 'name' => 'Durga Puja (Maha Ashtami)', 'name_hi' => 'दुर्गा पूजा (महाअष्टमी)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Durga Puja Maha Ashtami', 'desc_hi' => 'दुर्गा पूजा महाअष्टमी'],
        ['date' => '2027-10-08', 'name' => 'Durga Puja (Maha Navami)', 'name_hi' => 'दुर्गा पूजा (महानवमी)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Durga Puja Maha Navami', 'desc_hi' => 'दुर्गा पूजा महानवमी'],
        ['date' => '2027-10-09', 'name' => 'Vijaya Dashami (Dussehra)', 'name_hi' => 'विजयादशमी (दशहरा)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Dussehra Fair & Victory Celebration', 'desc_hi' => 'दशहरा मेला एवं विजयादशमी'],
        ['date' => '2027-10-29', 'name' => 'Deepawali (Diwali)', 'name_hi' => 'दीपावली (दिवाली)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Festival of Lights & Lakshmi Puja', 'desc_hi' => 'प्रकाश एवं महालक्ष्मी पूजन पर्व'],
        ['date' => '2027-10-31', 'name' => 'Chitragupta Puja / Bhai Dooj', 'name_hi' => 'चित्रगुप्त पूजा / भैया दूज', 'type' => ['GOVT', 'COURT', 'FESTIVAL'], 'desc' => 'Chitragupta Puja & Bhaiya Dooj', 'desc_hi' => 'चित्रगुप्त पूजा एवं भैया दूज पर्व'],

        // November 2027
        ['date' => '2027-11-04', 'name' => 'Chhath Puja (Day 1)', 'name_hi' => 'छठ पूजा (संध्या अर्घ्य)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Maha Parv of Sun Worship at Ganga & Gandak Ghats', 'desc_hi' => 'बिहार का महापर्व छठ (गंगा-गंडक घाट अर्घ्य)'],
        ['date' => '2027-11-05', 'name' => 'Chhath Puja (Day 2)', 'name_hi' => 'छठ पूजा (प्रातः अर्घ्य / पारण)', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Morning Arghya & Completion of Chhath Vrat', 'desc_hi' => 'उदीयमान सूर्य को अर्घ्य एवं पारण'],
        ['date' => '2027-11-14', 'name' => 'Kartik Purnima / Guru Nanak Jayanti', 'name_hi' => 'कार्तिक पूर्णिमा / गुरु नानक जयन्ती', 'type' => ['COURT', 'FESTIVAL'], 'desc' => 'Harihar Kshetra Sonpur Mela & Holy Snan', 'desc_hi' => 'हरिहर क्षेत्र सोनपुर मेला एवं कार्तिक स्नान'],

        // December 2027
        ['date' => '2027-12-03', 'name' => 'Dr. Rajendra Prasad Jayanti', 'name_hi' => 'देशरत्न डॉ. राजेन्द्र प्रसाद जयन्ती', 'type' => ['GOVT'], 'desc' => 'First President of India (Saran Pride)', 'desc_hi' => 'भारत के प्रथम राष्ट्रपति (सारण गौरव)'],
        ['date' => '2027-12-25', 'name' => 'Christmas Day', 'name_hi' => 'क्रिसमस दिवस', 'type' => ['GOVT', 'COURT', 'BANK', 'FESTIVAL'], 'desc' => 'Birth of Jesus Christ (Gazetted & Court Winter Recess)', 'desc_hi' => 'क्रिसमस महापर्व एवं शीतकालीन अवकाश']
    ];
}

function getAllBiharHolidays() {
    return array_merge(getBiharHolidays2026(), getBiharHolidays2027());
}

/**
 * Check if a date is a 2nd or 4th Saturday (Bank Holiday)
 */
function isSecondOrFourthSaturday($dateStr) {
    $ts = strtotime($dateStr);
    if ((int)date('N', $ts) !== 6) return false;
    $day = (int)date('j', $ts);
    return ($day >= 8 && $day <= 14) || ($day >= 22 && $day <= 28);
}

/**
 * Get active holiday details for today
 */
function getTodayHolidayDetails($dateStr = null) {
    if (!$dateStr) {
        $dateStr = date('Y-m-d');
    }
    $holidays = getAllBiharHolidays();
    $found = [];

    foreach ($holidays as $h) {
        if ($h['date'] === $dateStr) {
            $found[] = $h;
        }
    }

    $isSunday = ((int)date('N', strtotime($dateStr)) === 7);
    $is2nd4thSat = isSecondOrFourthSaturday($dateStr);

    return [
        'date' => $dateStr,
        'is_sunday' => $isSunday,
        'is_second_fourth_saturday' => $is2nd4thSat,
        'holidays' => $found,
        'is_govt_holiday' => ($isSunday || !empty(array_filter($found, fn($x) => in_array('GOVT', $x['type'])))),
        'is_court_holiday' => ($isSunday || !empty(array_filter($found, fn($x) => in_array('COURT', $x['type'])))),
        'is_bank_holiday' => ($isSunday || $is2nd4thSat || !empty(array_filter($found, fn($x) => in_array('BANK', $x['type']))))
    ];
}

/**
 * Get list of upcoming holidays & festivals
 */
function getUpcomingBiharHolidays($limit = 8, $typeFilter = 'ALL') {
    $today = date('Y-m-d');
    $holidays = getAllBiharHolidays();
    $upcoming = [];

    foreach ($holidays as $h) {
        if ($h['date'] >= $today) {
            if ($typeFilter === 'ALL' || in_array($typeFilter, $h['type'])) {
                $h['days_left'] = (int)round((strtotime($h['date']) - strtotime($today)) / 86400);
                $upcoming[] = $h;
                if ($limit > 0 && count($upcoming) >= $limit) break;
            }
        }
    }

    return $upcoming;
}

/**
 * Compute Indian National Calendar (Saka Samvat) & Hindu Lunar Panchang for a date (IST)
 */
function getTodayHinduPanchang($dateStr = null) {
    if (!$dateStr) {
        $dateStr = date('Y-m-d');
    }
    $ts = strtotime($dateStr . ' 06:30:00 Asia/Kolkata');
    $year = (int)date('Y', $ts);
    $isLeap = (($year % 4 === 0 && $year % 100 !== 0) || ($year % 400 === 0));

    // 1. Saka Samvat (Indian National Calendar)
    $chaitraStartDay = $isLeap ? 21 : 22;
    $chaitraStartTs = strtotime("$year-03-" . sprintf('%02d', $chaitraStartDay) . ' 00:00:00 Asia/Kolkata');

    if ($ts >= $chaitraStartTs) {
        $sakaYear = $year - 78;
        $daysSinceChaitra = (int)floor((strtotime($dateStr) - strtotime("$year-03-" . sprintf('%02d', $chaitraStartDay))) / 86400);
        $chaitraDays = $isLeap ? 31 : 30;
    } else {
        $prevYear = $year - 1;
        $prevLeap = (($prevYear % 4 === 0 && $prevYear % 100 !== 0) || ($prevYear % 400 === 0));
        $prevChaitraStartDay = $prevLeap ? 21 : 22;
        $sakaYear = $year - 79;
        $daysSinceChaitra = (int)floor((strtotime($dateStr) - strtotime("$prevYear-03-" . sprintf('%02d', $prevChaitraStartDay))) / 86400);
        $chaitraDays = $prevLeap ? 31 : 30;
    }

    $sakaMonths = [
        ['en' => 'Chaitra',     'hi' => 'चैत्र',      'days' => $chaitraDays],
        ['en' => 'Vaishakha',   'hi' => 'वैशाख',     'days' => 31],
        ['en' => 'Jyeshtha',    'hi' => 'ज्येष्ठ',    'days' => 31],
        ['en' => 'Ashadha',     'hi' => 'आषाढ़',     'days' => 31],
        ['en' => 'Shravana',    'hi' => 'श्रावण',     'days' => 31],
        ['en' => 'Bhadra',      'hi' => 'भाद्रपद',    'days' => 31],
        ['en' => 'Ashwin',      'hi' => 'आश्विन',     'days' => 30],
        ['en' => 'Kartika',     'hi' => 'कार्तिक',    'days' => 30],
        ['en' => 'Agrahayana',  'hi' => 'अग्रहायण',   'days' => 30],
        ['en' => 'Pausha',      'hi' => 'पौष',       'days' => 30],
        ['en' => 'Magha',       'hi' => 'माघ',       'days' => 30],
        ['en' => 'Phalguna',    'hi' => 'फाल्गुन',    'days' => 30],
    ];

    $rem = $daysSinceChaitra;
    $sakaMonthEn = 'Chaitra';
    $sakaMonthHi = 'चैत्र';
    $sakaDay = 1;
    foreach ($sakaMonths as $sm) {
        if ($rem < $sm['days']) {
            $sakaMonthEn = $sm['en'];
            $sakaMonthHi = $sm['hi'];
            $sakaDay = $rem + 1;
            break;
        }
        $rem -= $sm['days'];
    }

    // 2. Hindu Lunar Tithi & Paksha (calibrated to 2026-12-25 = Pausha Krishna Dwitiya)
    $synodicMonth = 29.530588853;
    $epochNewMoon = strtotime('2026-12-08 18:30:00 Asia/Kolkata');
    $diffDays = ($ts - $epochNewMoon) / 86400.0;
    $lunarAge = fmod($diffDays, $synodicMonth);
    if ($lunarAge < 0) $lunarAge += $synodicMonth;

    $tithiNum = (int)floor(($lunarAge / $synodicMonth) * 30) + 1; // 1..30
    if ($tithiNum > 30) $tithiNum = 30;

    $isShukla = ($tithiNum <= 15);
    $pakshaEn = $isShukla ? 'Shukla Paksha' : 'Krishna Paksha';
    $pakshaHi = $isShukla ? 'शुक्ल पक्ष' : 'कृष्ण पक्ष';

    $tithiNames = [
        1  => ['en' => 'Pratipada',  'hi' => 'प्रतिपदा'],
        2  => ['en' => 'Dwitiya',    'hi' => 'द्वितीया'],
        3  => ['en' => 'Tritiya',    'hi' => 'तृतीया'],
        4  => ['en' => 'Chaturthi',  'hi' => 'चतुर्थी'],
        5  => ['en' => 'Panchami',   'hi' => 'पंचमी'],
        6  => ['en' => 'Shashthi',   'hi' => 'षष्ठी'],
        7  => ['en' => 'Saptami',    'hi' => 'सप्तमी'],
        8  => ['en' => 'Ashtami',    'hi' => 'अष्टमी'],
        9  => ['en' => 'Navami',     'hi' => 'नवमी'],
        10 => ['en' => 'Dashami',    'hi' => 'दशमी'],
        11 => ['en' => 'Ekadashi',   'hi' => 'एकादशी'],
        12 => ['en' => 'Dwadashi',   'hi' => 'द्वादशी'],
        13 => ['en' => 'Trayodashi', 'hi' => 'त्रयोदशी'],
        14 => ['en' => 'Chaturdashi','hi' => 'चतुर्दशी'],
        15 => ['en' => 'Purnima',    'hi' => 'पूर्णिमा'],
        30 => ['en' => 'Amavasya',   'hi' => 'अमावस्या'],
    ];
    $tithiIdx = ($tithiNum === 30) ? 30 : (($tithiNum > 15) ? ($tithiNum - 15) : $tithiNum);
    $tithiEn = $tithiNames[$tithiIdx]['en'];
    $tithiHi = $tithiNames[$tithiIdx]['hi'];

    // Vikram Samvat changes at Chaitra Shukla Pratipada (approx Saka 1 Chaitra)
    $vikramSamvat = ($ts >= $chaitraStartTs) ? ($year + 57) : ($year + 56);

    return [
        'saka_year'     => $sakaYear,
        'saka_day'      => $sakaDay,
        'saka_month_en' => $sakaMonthEn,
        'saka_month_hi' => $sakaMonthHi,
        'vikram_samvat' => $vikramSamvat,
        'paksha_en'     => $pakshaEn,
        'paksha_hi'     => $pakshaHi,
        'tithi_en'      => $tithiEn,
        'tithi_hi'      => $tithiHi,
        'tithi_num'     => $tithiNum,
    ];
}
