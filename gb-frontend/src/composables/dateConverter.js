export function useDateConverter() {

    // CONVERT MYSQL DATE FORMAT INTO HUMAN READABLE (ex. May 2, 2025)
    const dateConverter = (date) => {
        if (!date) return 'N/A'
        
        return new Intl.DateTimeFormat('en-US', {
            year:  'numeric',
            month: 'short',
            day:   'numeric',
            timeZone: 'Asia/Manila'
        }).format(new Date(date))
    }

    // CONVERT MYSQL DATE FORMAT INTO HUMAN READABLE TIME (ex. 02:30:45 PM)
    const formatTime = (date) => {
        if (!date) return '';

        return new Intl.DateTimeFormat('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true,
            timeZone: 'Asia/Manila'
        }).format(new Date(date));
    };

    const formatDateForApi = (date) => {
        if (!date) return null;
        
        return new Intl.DateTimeFormat('en-CA').format(new Date(date));
    }

    return {
        dateConverter,
        formatTime,
        formatDateForApi
    }
}