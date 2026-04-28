export function useDateConverter() {

    // CONVERT MYSQL DATE FORMAT INTO HUMAN READABLE
    const dateConverter = (date) => {
        if (!date) return 'N/A'
        
        return new Intl.DateTimeFormat('en-US', {
            year:  'numeric',
            month: 'short',
            day:   'numeric',
        }).format(new Date(date))
    }

    const formatDateForApi = (date) => {
        if (!date) return null;
        
        return new Intl.DateTimeFormat('en-CA').format(new Date(date));
    }

    return {
        dateConverter,
        formatDateForApi
    }
}