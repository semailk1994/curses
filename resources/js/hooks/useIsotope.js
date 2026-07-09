import { useEffect, useRef, useCallback } from 'react';
import Isotope from 'isotope-layout';

export default function useIsotope(options = {}) {
    const containerRef = useRef(null);
    const isoRef = useRef(null);

    useEffect(() => {
        if (!containerRef.current) return;

        isoRef.current = new Isotope(containerRef.current, {
            itemSelector: '.iso-item',
            layoutMode: options.layoutMode || 'masonry',
            percentPosition: true,
            masonry: {
                columnWidth: options.columnWidth || '.iso-item',
                gutter: options.gutter || 0,
            },
            transitionDuration: options.transitionDuration || '0.4s',
            stagger: options.stagger || 30,
            ...options,
        });

        return () => {
            isoRef.current?.destroy();
        };
    }, []);

    const filter = useCallback((selector) => {
        isoRef.current?.arrange({ filter: selector });
    }, []);

    const layout = useCallback(() => {
        isoRef.current?.layout();
    }, []);

    return { containerRef, filter, layout, iso: isoRef };
}
