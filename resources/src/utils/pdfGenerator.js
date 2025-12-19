import { jsPDF } from "jspdf";
import "jspdf-autotable"; // Import the autotable plugin

import fontt from "../assets/fonts/font/Calibri Regular-normal.js";
import riyazFont from "../assets/fonts/font/RIYAZ-normal.js"; 



export function generatePDF({ columns, excludeColumns = ['actions'], rows, title = null , vm , headerTitles = [] }) {

    const locale = vm.$i18n.locale;

    const pdf = new jsPDF(
        locale === "fa" || locale === "pa"
            ? { orientation: "portrait", lang: "fa", direction: "rtl" }
            : { orientation: "portrait", lang: "en", direction: "ltr" }
    );

    // Add custom fonts to the VFS
    pdf.addFileToVFS("RIYAZ-normal.ttf", riyazFont); // Ensure 'font' contains the base64 encoded font string
    pdf.addFont("RIYAZ-normal.ttf", "RIYAZ", "normal");

    pdf.addFileToVFS("Calibri Regular-normal.ttf", fontt);
    pdf.addFont("Calibri Regular-normal.ttf", "Calibri Regular", "normal");

    
    let printColumns = columns.filter((item) => !excludeColumns.includes(item.field));

    // If the language is Persian, reverse the order of the columns
    if (locale === "fa" || locale === "pa") {
        printColumns.reverse();
    }

    // Function to detect if a string contains Persian characters
    const isRtl = locale === "fa" || locale === "pa";
    const isPersian = (text) => /[\u0600-\u06FF]/.test(text);


    if(title){
  
        pdf.setFont(isPersian(title) ? "RIYAZ" : "Calibri");
        pdf.setFontSize(isRtl ? 14 : 12);
        pdf.text(
            title,
            pdf.internal.pageSize.width - pdf.internal.pageSize.width/2,
            10,
            { align: isRtl ? "center" : "center", }
        );
    }


    if(headerTitles.length > 0 ){
        pdf.autoTable({
                
            body: headerTitles.map((row) => {
                const key = Object.keys(row)[0];
                const value = row[key];
        
                const isRtl = locale === "fa" || locale === "pa";
        
                
                const first = {
                    content: isRtl ? value : key,
                    styles: {
                    font: isPersian(isRtl ? value : key) ? "RIYAZ" : "Calibri",
                    halign: isRtl ? "right" : "left",
                    },
                };
        
                const second = {
                    content: isRtl ? key : value,
                    styles: {
                    font: isPersian(isRtl ? key : value) ? "RIYAZ" : "Calibri",
                    halign: isRtl ? "right" : "left",
                    },
                };
        
                return [first, second];
            }),
    
            margin : {
                left : 5,
                right : 5,
            },
           
            theme: "grid", // Use the grid theme
    
        });
    }




    // Generate the table with the custom fonts and direction based on the language
    pdf.autoTable({
        head: [
            printColumns.map((col) => {
                const headerContent = col.label ?? '';
            
                let headerFont = isPersian(headerContent) ? "RIYAZ" :  "Calibri";

                return {
                    content: headerContent,
                    styles: {
                        font: headerFont,
                        fontStyle: "bold", // Apply bold style
                        halign:
                            locale === "fa" || locale === "pa"
                                ? "right"
                                : "left", // Align based on language
                        fillColor: [255, 87, 34], // Orange background for headers
                        textColor: [255, 255, 255], // White text color
                    },
                };
            }),
        ],
        body: rows.map((row) =>
            printColumns.map((col) => {
                let content = row[col.field] ??  '';
                
                content = vm.$t(content);

                let font = isPersian(content) ? "RIYAZ" :  "Calibri";

                return {
                    content: content ?? '',
                    styles: {
                        font,
                        halign: isPersian(content) ? "right" : "left", // Align based on language
                    },
                };
            })
        ),
        margin : { left : 5, right : 5 },
        theme: "grid",
    });

    pdf.setFont("RIYAZ", "normal");
    pdf.setFontSize(9); // Set desired font size for Persian
    pdf.text(
        " تهیه شده توسط سیستم حسابداری الیت بوک: 0708112462 ",
        pdf.internal.pageSize.width - pdf.internal.pageSize.width/2,
        pdf.internal.pageSize.height - 10,
        { align: "center" }
    ); 

    const currentDate = new Date().toLocaleDateString(locale, {
        year: "numeric",
        month: "2-digit",
        day: "2-digit",
    });

    if((title == null || title == '') && headerTitles.length > 0){
        title = Object.values(headerTitles[0])[0] ?? '';
    }


    let fileName =  `${title} - ${currentDate}`;

    // Save the PDF
    pdf.save(`${fileName}.pdf`);
}

