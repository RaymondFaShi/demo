/**
 * sciCompute 科学计算
 * @Version 1.0.0
 */

import { create, all } from 'mathjs';

/**
 * SciCompute 科学计算类
 */
class SciCompute {

    /** 计算精度（有效数字位数） */
    private static readonly CALC_PRECISION = 20;

    /** 数学计算引擎 */
    private static readonly math = create( all, {
        number: 'BigNumber',
        precision: SciCompute.CALC_PRECISION,
    } );

    /**
     * 计算入口
     *
     * @param expression 数学表达式
     * @param variables 变量
     * @param precision 返回小数精度
     */
    public static calc(
        expression: string,
        variables: Record<string, string | number> = {},
        precision: number = 16
    ): string {
        // 变量注入
        const scope: Record<string, unknown> = {};
        for ( const [ name, value ] of Object.entries( variables ) ) {
            scope[ name ] = SciCompute.math.bignumber( value );
        }

        // 执行表达式
        const result = SciCompute.math.evaluate( expression, scope );

        // 检查计算结果
        if ( !SciCompute.math.isBigNumber( result ) || !result.isFinite() ) {
            throw new Error( 'invalid calculation result' );
        }

        // 舍入并返回字符串
        return result
            .toDecimalPlaces( precision, 4 )
            .toFixed( precision );
    }
}

export default SciCompute;