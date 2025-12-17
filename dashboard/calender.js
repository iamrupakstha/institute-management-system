// Enhanced Nepali Date Converter with automatic month progression
class BilingualCalendar {
    constructor() {
        // Current view states
        this.currentEnglishDate = new Date();
        this.currentNepaliDate = this.convertToBS(this.currentEnglishDate);
        
        // DOM elements
        this.englishCalendar = document.getElementById('english-calendar');
        this.nepaliCalendar = document.getElementById('nepali-calendar');
        this.toggle = document.getElementById('calendar-toggle');
        
        // Initialize
        this.initEventListeners();
        this.renderCalendars();
    }
    
    // Initialize event listeners
    initEventListeners() {
        // Calendar toggle
        this.toggle.addEventListener('change', () => this.toggleCalendar());
        
        // Navigation buttons
        document.querySelectorAll('.english-calendar .nav-button').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const offset = e.currentTarget.classList.contains('prev-month') ? -1 : 1;
                this.navigateEnglishMonth(offset);
            });
        });
        
        document.querySelectorAll('.nepali-calendar .nav-button').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const offset = e.currentTarget.classList.contains('prev-month') ? -1 : 1;
                this.navigateNepaliMonth(offset);
            });
        });
    }
    
    // Toggle between English and Nepali calendars
    toggleCalendar() {
        if (this.toggle.checked) {
            this.englishCalendar.style.display = 'none';
            this.nepaliCalendar.style.display = 'block';
        } else {
            this.englishCalendar.style.display = 'block';
            this.nepaliCalendar.style.display = 'none';
        }
    }
    
    // Navigation functions
    navigateEnglishMonth(offset) {
        this.currentEnglishDate.setMonth(this.currentEnglishDate.getMonth() + offset);
        this.currentNepaliDate = this.convertToBS(this.currentEnglishDate);
        this.renderCalendars();
    }
    
    navigateNepaliMonth(offset) {
        // Simplified month navigation for BS calendar
        let newMonth = this.currentNepaliDate.month + offset;
        let newYear = this.currentNepaliDate.year;
        
        if (newMonth > 12) {
            newMonth = 1;
            newYear++;
        } else if (newMonth < 1) {
            newMonth = 12;
            newYear--;
        }
        
        this.currentNepaliDate = { year: newYear, month: newMonth };
        this.currentEnglishDate = this.convertToAD(this.currentNepaliDate);
        this.renderCalendars();
    }
    
    // Render both calendars
    renderCalendars() {
        this.renderEnglishCalendar();
        this.renderNepaliCalendar();
    }
    
    // English calendar rendering
    renderEnglishCalendar() {
        const year = this.currentEnglishDate.getFullYear();
        const month = this.currentEnglishDate.getMonth();
        const today = new Date();
        
        // Set month/year header
        document.getElementById('english-month-year').textContent = 
            `${this.getEnglishMonthName(month)} ${year}`;
        
        // Generate calendar grid
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const daysInMonth = lastDay.getDate();
        const startingDay = firstDay.getDay();
        
        let calendarHTML = '';
        let day = 1;
        
        for (let i = 0; i < 6; i++) {
            calendarHTML += '<tr>';
            
            for (let j = 0; j < 7; j++) {
                if ((i === 0 && j < startingDay) || day > daysInMonth) {
                    calendarHTML += '<td></td>';
                } else {
                    const isToday = day === today.getDate() && 
                                   month === today.getMonth() && 
                                   year === today.getFullYear();
                    const isWeekend = j === 0 || j === 6;
                    
                    calendarHTML += `<td class="${isToday ? 'today' : ''} ${isWeekend ? 'weekend' : ''}">${day}</td>`;
                    day++;
                }
            }
            
            calendarHTML += '</tr>';
            if (day > daysInMonth) break;
        }
        
        document.getElementById('english-days').innerHTML = calendarHTML;
    }
    
    // Nepali calendar rendering
    renderNepaliCalendar() {
        const { year, month } = this.currentNepaliDate;
        const todayBS = this.convertToBS(new Date());
        
        // Set month/year header
        document.getElementById('nepali-month-year').textContent = 
            `${this.getNepaliMonthName(month)} ${year}`;
        
        // Generate calendar grid (simplified)
        const monthData = this.getBSMonthData(year, month);
        const daysInMonth = monthData.days;
        const startingDay = monthData.startDay;
        
        let calendarHTML = '';
        let day = 1;
        
        for (let i = 0; i < 6; i++) {
            calendarHTML += '<tr>';
            
            for (let j = 0; j < 7; j++) {
                if ((i === 0 && j < startingDay) || day > daysInMonth) {
                    calendarHTML += '<td></td>';
                } else {
                    const isToday = day === todayBS.day && 
                                   month === todayBS.month && 
                                   year === todayBS.year;
                    const isWeekend = j === 0 || j === 6;
                    
                    calendarHTML += `<td class="${isToday ? 'today' : ''} ${isWeekend ? 'weekend' : ''}">${day}</td>`;
                    day++;
                }
            }
            
            calendarHTML += '</tr>';
            if (day > daysInMonth) break;
        }
        
        document.getElementById('nepali-days').innerHTML = calendarHTML;
    }
    
    // Date conversion functions (simplified for example)
    convertToBS(adDate) {
        // Simplified conversion - in a real app, use a proper conversion library
        const adYear = adDate.getFullYear();
        const adMonth = adDate.getMonth() + 1;
        const adDay = adDate.getDate();
        
        // Example conversion for April 2025 (Baisakh 2082)
        if (adYear === 2025 && adMonth === 4) {
            return { year: 2082, month: 1, day: adDay - 13 }; // April 14 = Baisakh 1
        }
        // Add more conversion rules as needed
        
        return { year: 2082, month: 1, day: 1 }; // Default fallback
    }
    
    convertToAD(bsDate) {
        // Simplified conversion - inverse of the above
        if (bsDate.year === 2082 && bsDate.month === 1) {
            return new Date(2025, 3, bsDate.day + 13); // April (month 3 in JS)
        }
        // Add more conversion rules as needed
        
        return new Date(); // Default fallback
    }
    
    // Helper functions
    getEnglishMonthName(month) {
        const months = ["January", "February", "March", "April", "May", "June", 
                       "July", "August", "September", "October", "November", "December"];
        return months[month];
    }
    
    getNepaliMonthName(month) {
        const months = ["Baisakh", "Jestha", "Ashad", "Shrawan", "Bhadra", "Ashoj", 
                       "Kartik", "Mangsir", "Poush", "Magh", "Falgun", "Chaitra"];
        return months[month - 1];
    }
    
    getBSMonthData(year, month) {
        // Sample data structure for BS months
        const bsMonths = {
            2082: [
                { month: 1, name: "Baisakh", days: 31, startDay: 3 },
                { month: 2, name: "Jestha", days: 31, startDay: 6 },
                // ... more months
            ]
        };
        
        return bsMonths[year].find(m => m.month === month) || 
               { month, name: this.getNepaliMonthName(month), days: 30, startDay: 0 };
    }
}

// Initialize the calendar when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new BilingualCalendar();
});


class BilingualCalendar {
    constructor() {
        // Current view states
        this.currentEnglishDate = new Date();
        this.currentNepaliDate = this.convertToBS(this.currentEnglishDate);
        
        // Initialize
        this.initEventListeners();
        this.renderCalendars();
    }
    
    // Enhanced date conversion with proper day-of-week alignment
    convertToBS(adDate) {
        // Sample fixed conversion data for April 2025 (Baisakh 2082)
        // April 14, 2025 (Monday) = Baisakh 1, 2082 (Monday)
        const baseAD = new Date(2025, 3, 14); // April 14, 2025 (month is 0-indexed)
        const baseBS = { year: 2082, month: 1, day: 1 };
        
        // Calculate difference in days
        const diffDays = Math.floor((adDate - baseAD) / (1000 * 60 * 60 * 24));
        const bsDate = new Date(baseAD);
        bsDate.setDate(bsDate.getDate() + diffDays);
        
        // Calculate BS date (simplified for this example)
        const bsDay = baseBS.day + diffDays;
        let bsMonth = baseBS.month;
        let bsYear = baseBS.year;
        
        // Simple month adjustment (would need proper BS month lengths in real implementation)
        if (bsDay > 30) {
            bsMonth++;
            if (bsMonth > 12) {
                bsMonth = 1;
                bsYear++;
            }
        }
        
        // Get day of week (0=Sunday, 1=Monday, etc.)
        const dayOfWeek = bsDate.getDay();
        
        return {
            year: bsYear,
            month: bsMonth,
            day: bsDay,
            dayOfWeek: dayOfWeek
        };
    }
    
    // Render English calendar with proper day alignment
    renderEnglishCalendar() {
        const year = this.currentEnglishDate.getFullYear();
        const month = this.currentEnglishDate.getMonth();
        const today = new Date();
        
        document.getElementById('english-month-year').textContent = 
            `${this.getEnglishMonthName(month)} ${year}`;
        
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const daysInMonth = lastDay.getDate();
        const startingDay = firstDay.getDay();
        
        let calendarHTML = '';
        let day = 1;
        
        for (let i = 0; i < 6; i++) {
            calendarHTML += '<tr>';
            
            for (let j = 0; j < 7; j++) {
                if ((i === 0 && j < startingDay) || day > daysInMonth) {
                    calendarHTML += '<td></td>';
                } else {
                    const isToday = day === today.getDate() && 
                                   month === today.getMonth() && 
                                   year === today.getFullYear();
                    const isWeekend = j === 0 || j === 6;
                    
                    calendarHTML += `<td class="${isToday ? 'today' : ''} ${isWeekend ? 'weekend' : ''}">${day}</td>`;
                    day++;
                }
            }
            
            calendarHTML += '</tr>';
            if (day > daysInMonth) break;
        }
        
        document.getElementById('english-days').innerHTML = calendarHTML;
    }
    
    // Render Nepali calendar with proper day alignment
    renderNepaliCalendar() {
        const { year, month } = this.currentNepaliDate;
        const todayBS = this.convertToBS(new Date());
        
        document.getElementById('nepali-month-year').textContent = 
            `${this.getNepaliMonthName(month)} ${year}`;
        
        // Get starting day of week for the 1st of the month
        const firstOfMonthAD = this.convertToAD({ year, month, day: 1 });
        const startingDay = firstOfMonthAD.getDay();
        
        // Get days in month (simplified - would need actual BS month lengths)
        const daysInMonth = this.getBSMonthDays(year, month);
        
        let calendarHTML = '';
        let day = 1;
        
        for (let i = 0; i < 6; i++) {
            calendarHTML += '<tr>';
            
            for (let j = 0; j < 7; j++) {
                if ((i === 0 && j < startingDay) || day > daysInMonth) {
                    calendarHTML += '<td></td>';
                } else {
                    const isToday = day === todayBS.day && 
                                   month === todayBS.month && 
                                   year === todayBS.year;
                    const isWeekend = j === 0 || j === 6;
                    
                    calendarHTML += `<td class="${isToday ? 'today' : ''} ${isWeekend ? 'weekend' : ''}">${day}</td>`;
                    day++;
                }
            }
            
            calendarHTML += '</tr>';
            if (day > daysInMonth) break;
        }
        
        document.getElementById('nepali-days').innerHTML = calendarHTML;
    }
    
    // Helper function to get days in BS month (simplified)
    getBSMonthDays(year, month) {
        // Sample data - would need complete data for all years
        const bsMonths = {
            2082: [31, 31, 32, 31, 31, 30, 30, 29, 30, 29, 30, 30]
        };
        return bsMonths[year]?.[month - 1] || 30;
    }
    
    // Convert BS to AD date (simplified)
    convertToAD(bsDate) {
        // Fixed point: Baisakh 1, 2082 = April 14, 2025 (Monday)
        const baseBS = { year: 2082, month: 1, day: 1 };
        const baseAD = new Date(2025, 3, 14);
        
        // Calculate difference in days
        const bsDaysSinceBase = (bsDate.year - baseBS.year) * 365 + 
                              (bsDate.month - baseBS.month) * 30 + 
                              (bsDate.day - baseBS.day);
        
        const adDate = new Date(baseAD);
        adDate.setDate(adDate.getDate() + bsDaysSinceBase);
        return adDate;
    }
    
    // ... (rest of the class methods remain the same)
}