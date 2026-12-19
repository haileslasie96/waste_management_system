(function () {
    'use strict';

    const translations = {
        'Smart Waste Management': 'ብልህ የቆሻሻ አያያዝ',
        'Technology for a Cleaner Community': 'ቴክኖሎጂ ለንጹህ ማህበረሰብ',
        'By connecting residents, administrators and waste collection workers, the system promotes community participation and environmental responsibility.': 'ነዋሪዎችን፣ አስተዳዳሪዎችን እና የቆሻሻ ማንሳት ሠራተኞችን በማገናኘት ስርዓቱ የማህበረሰብ ተሳትፎን እና የአካባቢ ኃላፊነትን ያበረታታል።',
        'Making waste management smarter, easier and more accessible.': 'የቆሻሻ አያያዝን ዘመናዊ፣ ቀላል እና ተደራሽ ማድረግ።',
        'Our platform focuses on improving waste management across neighborhoods in Wolaita Sodo.': 'መድረካችን በወላይታ ሶዶ ሰፈሮች የቆሻሻ አያያዝን ለማሻሻል ያተኩራል።',
        'Working together for a cleaner, healthier and greener Wolaita Sodo.': 'ለንጹህ፣ ጤናማ እና አረንጓዴ ወላይታ ሶዶ በጋራ እንስራ።',
        'Easy Reporting': 'ቀላል ሪፖርት ማድረግ',
        'Location Tracking': 'አካባቢን መከታተል',
        'Community Driven': 'በማህበረሰብ የሚመራ',
        'Request Pickup': 'የቆሻሻ ማንሳት ይጠይቁ',
        'My Requests': 'ጥያቄዎቼ',
        'New Request': 'አዲስ ጥያቄ',
        'New Pickup Request': 'አዲስ የቆሻሻ ማንሳት ጥያቄ',
        'No pickup requests yet.': 'እስካሁን የቆሻሻ ማንሳት ጥያቄ የለም።',
        'Request rejected': 'ጥያቄው ውድቅ ተደርጓል',
        'Submitted': 'ገብቷል',
        'In_progress': 'በሂደት ላይ',
        'View My Reports': 'ሪፖርቶቼን ይመልከቱ',
        'Please select a location on the map.': 'እባክዎ በካርታው ላይ ቦታ ይምረጡ።',
        'Please complete all required fields and select a map location.': 'እባክዎ ሁሉንም አስፈላጊ መረጃዎች ይሙሉ እና በካርታው ላይ ቦታ ይምረጡ።',
        'Please check your information and try again.': 'እባክዎ መረጃዎን ያረጋግጡና እንደገና ይሞክሩ።',
        'Please upload a report photo.': 'እባክዎ የሪፖርቱን ፎቶ ይጫኑ።',
        'Your waste pickup request was submitted successfully!': 'የቆሻሻ ማንሳት ጥያቄዎ በተሳካ ሁኔታ ገብቷል!',
        'Your illegal dumping report was submitted successfully!': 'የሕገወጥ ቆሻሻ መጣያ ሪፖርትዎ በተሳካ ሁኔታ ገብቷል!',
        'Unable to save your report. Please try again.': 'ሪፖርትዎን ማስቀመጥ አልተቻለም። እባክዎ እንደገና ይሞክሩ።',
        'Image upload failed. Please try again.': 'ምስሉን መጫን አልተሳካም። እባክዎ እንደገና ይሞክሩ።',
        'Manage your assigned waste collection activities.': 'የተመደቡልዎን የቆሻሻ ማንሳት ተግባራት ያስተዳድሩ።',
        'Manage your waste collection requests here.': 'የቆሻሻ ማንሳት ጥያቄዎችዎን እዚህ ያስተዳድሩ።',
        'No photo': 'ፎቶ የለም',
        'No action available': 'ምንም ተግባር አይገኝም',
        'Pickup request updated and resident notified successfully.': 'የማንሳት ጥያቄው ተዘምኗል እና ነዋሪው ተነግሮታል።',
        'Request could not be updated.': 'ጥያቄውን ማዘመን አልተቻለም።',
        'Request was not found or is no longer pending.': 'ጥያቄው አልተገኘም ወይም ከእንግዲህ በመጠባበቅ ላይ አይደለም።',
        'Dumping report updated successfully.': 'የቆሻሻ መጣያ ሪፖርቱ በተሳካ ሁኔታ ተዘምኗል።',
        'Report was not found or could not be updated.': 'ሪፖርቱ አልተገኘም ወይም ማዘመን አልተቻለም።',
        'Task status updated successfully!': 'የሥራው ሁኔታ በተሳካ ሁኔታ ተዘምኗል!',
        'Manage All Requests': 'ሁሉንም ጥያቄዎች ያስተዳድሩ',
        'Manage My Tasks': 'ሥራዎቼን ያስተዳድሩ',
        'Building a Cleaner Wolaita Sodo': 'ንጹህ ወላይታ ሶዶን እንገንባ',
        'Cleaner and Greener': 'ንጹህ እና አረንጓዴ',
        'Together for a': 'ለአንድነት እንስራ',
        'Request waste collection, report illegal dumping, and help create a healthier environment for everyone in our community.': 'የቆሻሻ ማንሳት ይጠይቁ፣ ሕገወጥ ቆሻሻ መጣያን ያሳውቁ፣ እና ለማህበረሰባችን ጤናማ አካባቢ እንዲኖር ያግዙ።',
        'Request Waste Pickup': 'የቆሻሻ ማንሳት ይጠይቁ',
        'Report Illegal Dumping': 'ሕገወጥ ቆሻሻ መጣያን ያሳውቁ',
        'Login': 'ግባ',
        'Login to Account': 'ወደ መለያ ግባ',
        'Get Started': 'ይጀምሩ',
        'Home': 'መነሻ',
        'Services': 'አገልግሎቶች',
        'About': 'ስለ እኛ',
        'About Us': 'ስለ እኛ',
        'Contact': 'አግኙን',
        'OUR SERVICES': 'አገልግሎቶቻችን',
        'How Can We Help You?': 'እንዴት ልናግዝዎት እንችላለን?',
        'Waste Pickup Request': 'የቆሻሻ ማንሳት ጥያቄ',
        'Report Illegal Dumping': 'ሕገወጥ ቆሻሻ መጣያን ያሳውቁ',
        'Track Waste Locations': 'የቆሻሻ ቦታዎችን ይከታተሉ',
        'Learn More': 'ተጨማሪ ይወቁ',
        'ABOUT ECOSODO': 'ስለ ኢኮሶዶ',
        'OUR LOCATION': 'አካባቢያችን',
        'Serving Wolaita Sodo': 'ለወላይታ ሶዶ አገልግሎት እንሰጣለን',
        'Be Part of a Cleaner Wolaita Sodo!': 'ወላይታ ሶዶን ንጹህ ለማድረግ ይተባበሩ!',
        'Join Our Community': 'ማህበረሰባችንን ይቀላቀሉ',
        'Join our community and help improve waste management in your neighborhood.': 'ማህበረሰባችንን ይቀላቀሉ እና በአካባቢዎ የቆሻሻ አያያዝን ለማሻሻል ያግዙ።',
        'Our Mission': 'ተልዕኮአችን',
        'Clean Environment': 'ንጹህ አካባቢ',
        'Small actions create a big difference.': 'ትንንሽ ተግባራት ትልቅ ለውጥ ያመጣሉ።',
        'Community': 'ማህበረሰብ',
        'Collection': 'ማንሳት',
        'Location': 'አካባቢ',
        'Eco Friendly': 'ለአካባቢ ተስማሚ',
        'Resident Participation': 'የነዋሪዎች ተሳትፎ',
        'Waste Pickup Services': 'የቆሻሻ ማንሳት አገልግሎት',
        'Map-Based Reporting': 'በካርታ ላይ ሪፖርት ማድረግ',
        'Cleaner Neighborhoods': 'ንጹህ ሰፈሮች',
        'Dashboard': 'ዳሽቦርድ',
        'Logout': 'ውጣ',
        'Register': 'ይመዝገቡ',
        'Register as a resident': 'እንደ ነዋሪ ይመዝገቡ',
        'Create Account': 'መለያ ይፍጠሩ',
        'Join EcoSodo': 'ኢኮሶዶን ይቀላቀሉ',
        'Welcome Back!': 'እንኳን ደህና መጡ!',
        'Enter your account information': 'የመለያዎን መረጃ ያስገቡ',
        'Email Address': 'የኢሜይል አድራሻ',
        'Phone Number': 'ስልክ ቁጥር',
        'Full Name': 'ሙሉ ስም',
        'Password': 'የይለፍ ቃል',
        'Confirm Password': 'የይለፍ ቃሉን ያረጋግጡ',
        'Enter your full name': 'ሙሉ ስምዎን ያስገቡ',
        'Enter your email': 'ኢሜይልዎን ያስገቡ',
        'Enter phone number': 'ስልክ ቁጥርዎን ያስገቡ',
        'Minimum 8 characters': 'ቢያንስ 8 ፊደላት',
        'Confirm your password': 'የይለፍ ቃልዎን ያረጋግጡ',
        'Already have an account?': 'መለያ አለዎት?',
        "Don't have an account?": 'መለያ የለዎትም?',
        'Back to Home': 'ወደ መነሻ ተመለስ',
        'Request waste collection in your neighborhood': 'በአካባቢዎ ቆሻሻ እንዲነሳ ይጠይቁ',
        'Waste Category *': 'የቆሻሻ ዓይነት *',
        'Select waste category': 'የቆሻሻ ዓይነት ይምረጡ',
        'Household Waste': 'የቤት ቆሻሻ',
        'Plastic Waste': 'የፕላስቲክ ቆሻሻ',
        'Organic Waste': 'ኦርጋኒክ ቆሻሻ',
        'Construction Waste': 'የግንባታ ቆሻሻ',
        'Neighborhood / Kebele *': 'ሰፈር / ቀበሌ *',
        'Neighborhood / Kebele': 'ሰፈር / ቀበሌ',
        'Enter your neighborhood or kebele': 'ሰፈርዎን ወይም ቀበሌዎን ያስገቡ',
        'Description': 'መግለጫ',
        'Describe the waste collection problem...': 'የቆሻሻ ማንሳት ችግሩን ይግለጹ...',
        'Preferred Collection Date': 'የሚመርጡት የማንሳት ቀን',
        'Submit Request': 'ጥያቄ ያስገቡ',
        'Cancel': 'ሰርዝ',
        'Report Illegal Waste Dumping': 'ሕገወጥ ቆሻሻ መጣያን ሪፖርት ያድርጉ',
        'Help keep Wolaita Sodo clean by reporting illegal waste dumping.': 'ሕገወጥ ቆሻሻ መጣያን በማሳወቅ ወላይታ ሶዶን ንጹህ እንዲሆን ያግዙ።',
        'Enter your neighborhood': 'ሰፈርዎን ያስገቡ',
        'Description of the Problem': 'የችግሩ መግለጫ',
        'Describe the illegal dumping location and problem...': 'ሕገወጥ ቆሻሻ የተጣለበትን ቦታ እና ችግሩን ይግለጹ...',
        'Upload Evidence Photo': 'ማስረጃ ፎቶ ይጫኑ',
        'Select the Dumping Location on the Map': 'ቆሻሻ የተጣለበትን ቦታ በካርታው ላይ ይምረጡ',
        'Click on the map to select the location.': 'ቦታውን ለመምረጥ ካርታውን ይጫኑ።',
        'Submit Report': 'ሪፖርት ያስገቡ',
        'My Pickup Requests': 'የቆሻሻ ማንሳት ጥያቄዎቼ',
        'Monitor your waste collection requests': 'የቆሻሻ ማንሳት ጥያቄዎችዎን ይከታተሉ',
        'Request History': 'የጥያቄ ታሪክ',
        'Request ID': 'የጥያቄ መለያ',
        'Waste Type': 'የቆሻሻ ዓይነት',
        'Neighborhood': 'ሰፈር',
        'Preferred Date': 'የተመረጠ ቀን',
        'Submission Date': 'የቀረበበት ቀን',
        'Progress': 'ሂደት',
        'My Illegal Dumping Reports': 'የሕገወጥ ቆሻሻ መጣያ ሪፖርቶቼ',
        'View your submitted reports and their current status.': 'ያስገቧቸውን ሪፖርቶች እና ወቅታዊ ሁኔታቸውን ይመልከቱ።',
        'Submit New Report': 'አዲስ ሪፖርት ያስገቡ',
        'My Notifications': 'ማሳወቂያዎቼ',
        'Stay updated about your waste collection requests and reports.': 'ስለ ቆሻሻ ማንሳት ጥያቄዎችዎ እና ሪፖርቶችዎ ወቅታዊ መረጃ ያግኙ።',
        'Stay updated about your assigned waste collection tasks.': 'ስለተመደቡልዎ የቆሻሻ ማንሳት ሥራዎች ወቅታዊ መረጃ ያግኙ።',
        'No notifications yet.': 'እስካሁን ማሳወቂያ የለም።',
        'New updates will appear here.': 'አዲስ መረጃዎች እዚህ ይታያሉ።',
        'My Tasks': 'ሥራዎቼ',
        'My Assigned Tasks': 'የተመደቡልኝ ሥራዎች',
        'Assigned Tasks': 'የተመደቡ ሥራዎች',
        'In Progress': 'በሂደት ላይ',
        'Completed Tasks': 'የተጠናቀቁ ሥራዎች',
        'My Recent Tasks': 'የቅርብ ጊዜ ሥራዎቼ',
        'Task ID': 'የሥራ መለያ',
        'Collection Date': 'የማንሳት ቀን',
        'You currently have no assigned tasks.': 'በአሁኑ ጊዜ የተመደበልዎ ሥራ የለም።',
        'Task completed successfully!': 'ሥራው በተሳካ ሁኔታ ተጠናቋል!',
        'Resident Dashboard': 'የነዋሪ ዳሽቦርድ',
        'Waste Management Portal': 'የቆሻሻ አያያዝ መግቢያ',
        'Total Requests': 'ጠቅላላ ጥያቄዎች',
        'Pending Requests': 'በመጠባበቅ ላይ ያሉ ጥያቄዎች',
        'Approved Requests': 'የተፈቀዱ ጥያቄዎች',
        'Completed Requests': 'የተጠናቀቁ ጥያቄዎች',
        'Recent Pickup Requests': 'የቅርብ ጊዜ የማንሳት ጥያቄዎች',
        'View All': 'ሁሉንም ይመልከቱ',
        'Admin Dashboard': 'የአስተዳዳሪ ዳሽቦርድ',
        'Worker Dashboard': 'የሠራተኛ ዳሽቦርድ',
        'Pickup Requests': 'የማንሳት ጥያቄዎች',
        'Dumping Reports': 'የቆሻሻ መጣያ ሪፖርቶች',
        'Manage waste collection and environmental reports in Wolaita Sodo.': 'በወላይታ ሶዶ የቆሻሻ ማንሳትን እና የአካባቢ ሪፖርቶችን ያስተዳድሩ።',
        'Total Residents': 'ጠቅላላ ነዋሪዎች',
        'Total Workers': 'ጠቅላላ ሠራተኞች',
        'Total Pickup Requests': 'ጠቅላላ የማንሳት ጥያቄዎች',
        'Total Dumping Reports': 'ጠቅላላ የቆሻሻ መጣያ ሪፖርቶች',
        'Pending Reports': 'በመጠባበቅ ላይ ያሉ ሪፖርቶች',
        'Manage All Requests': 'ሁሉንም ጥያቄዎች ያስተዳድሩ',
        'Assign Workers': 'ሠራተኞችን መድብ',
        'Manage Illegal Dumping Reports': 'የሕገወጥ ቆሻሻ መጣያ ሪፖርቶችን ያስተዳድሩ',
        'Manage Waste Pickup Requests': 'የቆሻሻ ማንሳት ጥያቄዎችን ያስተዳድሩ',
        'Worker Assignment Management': 'የሠራተኛ ምደባ አስተዳደር',
        'Assign Approved Request': 'የተፈቀደ ጥያቄ ይመድቡ',
        'Select Pickup Request': 'የማንሳት ጥያቄ ይምረጡ',
        'Choose Request': 'ጥያቄ ይምረጡ',
        'Select Worker': 'ሠራተኛ ይምረጡ',
        'Choose Worker': 'ሠራተኛ ይምረጡ',
        'Assign Worker': 'ሠራተኛ ይመድቡ',
        'There are no approved requests ready for assignment.': 'ለምደባ ዝግጁ የሆኑ የተፈቀዱ ጥያቄዎች የሉም።',
        'There are no active worker accounts available. Add or activate a worker account, then try again.': 'ንቁ የሠራተኛ መለያ የለም። የሠራተኛ መለያ ይጨምሩ ወይም ያንቁና እንደገና ይሞክሩ።',
        'Existing Assignments': 'ያሉ ምደባዎች',
        'Assignment ID': 'የምደባ መለያ',
        'Assigned Date': 'የተመደበበት ቀን',
        'Resident': 'ነዋሪ',
        'Phone': 'ስልክ',
        'Description': 'መግለጫ',
        'Photo': 'ፎቶ',
        'Action': 'ተግባር',
        'Update': 'አዘምን',
        'Status': 'ሁኔታ',
        'Worker': 'ሠራተኛ',
        'Date': 'ቀን',
        'Back to Dashboard': 'ወደ ዳሽቦርድ ተመለስ',
        'Yes': 'አዎ',
        'Pending': 'በመጠባበቅ ላይ',
        'Approved': 'ጸድቋል',
        'Assigned': 'ተመድቧል',
        'Rejected': 'ውድቅ ተደርጓል',
        'Completed': 'ተጠናቋል',
        'Investigating': 'በምርመራ ላይ',
        'Resolved': 'ተፈትቷል',
        'Mark as Read': 'እንደተነበበ ምልክት አድርግ',
        'Quick Links': 'ፈጣን አገናኞች',
        'All Rights Reserved.': 'መብቱ በሕግ የተጠበቀ ነው።',
        'Map data': 'የካርታ መረጃ',
        'Open the map': 'ካርታውን ክፈት',
        'Email us': 'ኢሜይል ይላኩልን',
        'Invalid request.': 'የተሳሳተ ጥያቄ ነው።',
        'Invalid request or worker.': 'የተሳሳተ ጥያቄ ወይም ሠራተኛ ነው።',
        'Worker assigned successfully! Worker and resident notified.': 'ሠራተኛው በተሳካ ሁኔታ ተመድቧል! ሠራተኛውና ነዋሪው ተነግሯቸዋል።',
        'Invalid email or password, or account inactive.': 'የተሳሳተ ኢሜይል ወይም የይለፍ ቃል ነው፣ ወይም መለያው ንቁ አይደለም።',
        'Please enter your email and password.': 'ኢሜይልዎን እና የይለፍ ቃልዎን ያስገቡ።',
        'Registration successful! You can now login.': 'ምዝገባው ተሳክቷል! አሁን መግባት ይችላሉ።',
        'Please fill in all fields.': 'እባክዎ ሁሉንም ቦታዎች ይሙሉ።',
        'Please enter a valid email address.': 'ትክክለኛ የኢሜይል አድራሻ ያስገቡ።',
        'Please enter a valid phone number.': 'ትክክለኛ ስልክ ቁጥር ያስገቡ።',
        'Password must contain at least 8 characters.': 'የይለፍ ቃሉ ቢያንስ 8 ፊደላት መያዝ አለበት።',
        'Passwords do not match.': 'የይለፍ ቃሎቹ አይዛመዱም።',
        'This email is already registered.': 'ይህ ኢሜይል አስቀድሞ ተመዝግቧል።',
        'Other': 'ሌላ',
    };

    function translateText(text) {
        let translated = text;
        Object.keys(translations)
            .sort((a, b) => b.length - a.length)
            .forEach((english) => {
                const pattern = english.trim().split(/\s+/)
                    .map((part) => part.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'))
                    .join('\\s+');
                translated = translated.replace(new RegExp(pattern, 'g'), translations[english]);
            });
        return translated;
    }

    function applyTranslations(language) {
        document.documentElement.lang = language;
        if (language !== 'am') return;

        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
        let node;
        while ((node = walker.nextNode())) {
            if (node.parentElement && node.parentElement.closest('.language-picker, script, style, textarea, code')) continue;
            node.nodeValue = translateText(node.nodeValue);
        }

        document.querySelectorAll('[placeholder], [title], [aria-label]').forEach((element) => {
            ['placeholder', 'title', 'aria-label'].forEach((attribute) => {
                if (element.hasAttribute(attribute)) {
                    element.setAttribute(attribute, translateText(element.getAttribute(attribute)));
                }
            });
        });
        document.querySelectorAll('input[type="submit"], input[type="button"]').forEach((element) => {
            element.value = translateText(element.value);
        });
        document.title = translateText(document.title);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('language-toggle');
        const language = document.documentElement.lang || 'en';
        applyTranslations(language);
        if (!toggle) return;

        toggle.addEventListener('click', function () {
            const url = new URL(window.location.href);
            url.searchParams.set('lang', toggle.dataset.language);
            window.location.assign(url.toString());
        });
    });
})();
